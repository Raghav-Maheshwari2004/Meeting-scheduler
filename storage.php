<?php

declare(strict_types=1);

const DATA_FILE = __DIR__ . DIRECTORY_SEPARATOR . 'data.json';

function load_data(): array {
    if (!file_exists(DATA_FILE)) {
        $initial = [
            'users' => [],
            'meetings' => [],
            'counters' => [
                'users' => 0,
                'meetings' => 0,
            ],
        ];
        file_put_contents(DATA_FILE, json_encode($initial, JSON_PRETTY_PRINT));
        return $initial;
    }
    $json = file_get_contents(DATA_FILE);
    $data = json_decode($json, true);
    if (!is_array($data)) {
        $data = [
            'users' => [],
            'meetings' => [],
            'counters' => [
                'users' => 0,
                'meetings' => 0,
            ],
        ];
    }
   
    $data['users'] = $data['users'] ?? [];
    $data['meetings'] = $data['meetings'] ?? [];
    $data['counters'] = $data['counters'] ?? ['users' => 0, 'meetings' => 0];
    $data['counters']['users'] = (int)($data['counters']['users'] ?? 0);
    $data['counters']['meetings'] = (int)($data['counters']['meetings'] ?? 0);
    return $data;
}

function save_data(array $data): void {
   
    $fp = fopen(DATA_FILE, 'c+');
    ftruncate($fp, 0);
    rewind($fp);
    fwrite($fp, json_encode($data, JSON_PRETTY_PRINT));
    fflush($fp);
    flock($fp, LOCK_UN);
    fclose($fp);
}

function now_iso(): string { return gmdate('Y-m-d\TH:i:s\Z'); }

function generate_uuid(): string {
    $bytes = random_bytes(6);
    $num = unpack('J', str_pad($bytes, 8, "\0", STR_PAD_LEFT))[1] ?? 0;
    $base36 = substr(strtolower(base_convert((string)$num, 10, 36)), 0, 8);
    if (strlen($base36) < 8) { $base36 = str_pad($base36, 8, '0', STR_PAD_LEFT); }
    return $base36;
}

// User helpers
function storage_find_user_by_email(string $email): ?array {
    $data = load_data();
    foreach ($data['users'] as $u) {
        if (strcasecmp($u['email'], $email) === 0) return $u;
    }
    return null;
}

function storage_find_user_by_uuid(string $uuid): ?array {
    $data = load_data();
    foreach ($data['users'] as $u) {
        if ($u['uuid'] === $uuid) return $u;
    }
    return null;
}

function storage_find_user_by_id(int $id): ?array {
    $data = load_data();
    foreach ($data['users'] as $u) {
        if ((int)$u['id'] === $id) return $u;
    }
    return null;
}

function storage_create_user(string $email, string $password): array {
    $data = load_data();

    foreach ($data['users'] as $u) {
        if (strcasecmp($u['email'], $email) === 0) {
            throw new RuntimeException('Email already registered');
        }
    }

    $uuid = generate_uuid();
    $existingUuids = array_column($data['users'], 'uuid');
    while (in_array($uuid, $existingUuids, true)) {
        $uuid = generate_uuid();
    }

    $data['counters']['users'] = (int)($data['counters']['users'] ?? 0) + 1;
    $id = $data['counters']['users'];

    $user = [
        'id' => $id,
        'uuid' => $uuid,
        'email' => $email,
        'password_hash' => password_hash($password, PASSWORD_DEFAULT),
        'created_at' => now_iso(),
    ];

    $data['users'][] = $user;
    save_data($data);

    return $user;
}

function storage_verify_login(string $email, string $password): ?array {
    $u = storage_find_user_by_email($email);
    if ($u && password_verify($password, $u['password_hash'])) return $u;
    return null;
}

function storage_create_meeting(array $args): array {
    $required = ['title','date','time','duration','creator_user_id','participant_uuid'];
    foreach ($required as $k) {
        if (!array_key_exists($k, $args)) {
            throw new InvalidArgumentException('Missing field: ' . $k);
        }
    }

    $title = trim((string)$args['title']);
    $date = trim((string)$args['date']);      
    $time = trim((string)$args['time']);      
    $duration = (int)$args['duration'];       
    $creator_user_id = (int)$args['creator_user_id'];
    $participant_uuid = trim((string)$args['participant_uuid']);

    if ($title === '' || $date === '' || $time === '' || $duration < 1) {
        throw new InvalidArgumentException('Invalid meeting data');
    }

    $data = load_data();

    // Check if participant exists
    $participant_user = null;
    foreach ($data['users'] as $u) {
        if (($u['uuid'] ?? '') === $participant_uuid) { 
            $participant_user = $u; 
            break; 
        }
    }
    
    if (!$participant_user) {
        throw new RuntimeException('Participant not found with the provided UUID');
    }

    $data['counters']['meetings'] = (int)($data['counters']['meetings'] ?? 0) + 1;
    $id = $data['counters']['meetings'];

    $meeting = [
        'id' => $id,
        'title' => $title,
        'date' => $date,
        'time' => $time,
        'duration' => $duration,
        'creator_user_id' => $creator_user_id,
        'participant_uuid' => $participant_uuid,
        'participant_user_id' => (int)$participant_user['id'],
        'status' => 'pending', 
        'created_at' => now_iso(),
        'updated_at' => now_iso(),
    ];

    $data['meetings'][] = $meeting;
    save_data($data);

    return $meeting;
}

function storage_get_meetings_for_user(int $user_id): array {
    $data = load_data();
    $user_id = (int)$user_id;
    $out = [];
    foreach ($data['meetings'] as $m) {
        if ((int)($m['creator_user_id'] ?? 0) === $user_id || (int)($m['participant_user_id'] ?? 0) === $user_id) {
            $out[] = $m;
        }
    }
    return $out;
}

function storage_get_meeting_by_id(int $id): ?array {
    $data = load_data();
    foreach ($data['meetings'] as $m) {
        if ((int)($m['id'] ?? 0) === (int)$id) return $m;
    }
    return null;
}

function storage_update_meeting(int $meeting_id, array $updates, ?int $user_id = null): ?array {
    $data = load_data();
    $meeting = null;
    $meeting_index = null;
    
    foreach ($data['meetings'] as $index => $m) {
        if ((int)$m['id'] === $meeting_id) {
            // Check if the user is the creator of this meeting
            if ($user_id !== null && (int)$m['creator_user_id'] !== $user_id) {
                throw new RuntimeException('You are not authorized to edit this meeting');
            }
            $meeting = $m;
            $meeting_index = $index;
            break;
        }
    }
    
    if ($meeting === null) {
        return null;
    }
    
    // Only allow specific fields to be updated
    $allowed_fields = ['title', 'date', 'time', 'duration'];
    foreach ($allowed_fields as $field) {
        if (array_key_exists($field, $updates)) {
            $meeting[$field] = $updates[$field];
        }
    }
    
    $meeting['updated_at'] = now_iso();
    $data['meetings'][$meeting_index] = $meeting;
    save_data($data);
    
    return $meeting;
}

function storage_update_meeting_status(int $meeting_id, string $status, ?int $user_id = null): ?array {
    $data = load_data();
    $meeting = null;
    $meeting_index = null;
    
    foreach ($data['meetings'] as $index => $m) {
        if ((int)$m['id'] === $meeting_id) {
                       $meeting = $m;
            $meeting_index = $index;
            break;
        }
    }
    
    if ($meeting === null) {
        return null;
    }
    
    $meeting['status'] = $status;
    $meeting['updated_at'] = now_iso();
    $data['meetings'][$meeting_index] = $meeting;
    save_data($data);
    
    return $meeting;
}

function storage_get_meeting_by_id_and_user(int $meeting_id, int $user_id): ?array {
    $data = load_data();
    foreach ($data['meetings'] as $m) {
        if ((int)$m['id'] === $meeting_id && 
            ((int)$m['creator_user_id'] === $user_id || (int)$m['participant_user_id'] === $user_id)) {
            return $m;
        }
    }
    return null;
}

function storage_delete_meeting(int $id, ?int $user_id = null): bool {
    $data = load_data();
    $meeting_index = null;
    
    foreach ($data['meetings'] as $index => $m) {
        if ((int)$m['id'] === $id) {
            // If user_id is provided, check permissions
            if ($user_id !== null && 
                (int)$m['creator_user_id'] !== $user_id && 
                (int)$m['participant_user_id'] !== $user_id) {
                throw new RuntimeException('You are not authorized to delete this meeting');
            }
            $meeting_index = $index;
            break;
        }
    }
    
    if ($meeting_index === null) {
        return false;
    }
    
    array_splice($data['meetings'], $meeting_index, 1);
    save_data($data);
    return true;
    $new = [];
    foreach ($data['meetings'] as $m) {
        if ((int)($m['id'] ?? 0) !== (int)$id) $new[] = $m;
    }
    $data['meetings'] = $new;
    save_data($data);
}
