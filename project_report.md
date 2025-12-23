# Meeting Scheduler - Project Report

## Project Overview
Meeting Scheduler is a web-based application that allows users to schedule and manage meetings with other participants. The application provides a user-friendly interface for creating, viewing, editing, and deleting meetings.

## Technical Stack
- **Frontend**: HTML5, CSS3, JavaScript (Vanilla)
- **Backend**: PHP
- **Authentication**: Session-based
- **Data Storage**: JSON-based storage system
- **Responsive Design**: Mobile-friendly interface

## Key Features

### 1. User Authentication
- User registration and login system
- Session management
- Secure password handling

### 2. Meeting Management
- Create new meetings with title, date, time, and duration
- Invite participants using their unique UUID
- View all scheduled meetings
- Edit existing meetings
- Delete meetings
- Search functionality to find specific meetings

### 3. User Interface
- Clean and intuitive dashboard
- Responsive design that works on desktop and mobile devices
- Real-time feedback for user actions
- Clear status indicators for meeting status (upcoming, in-progress, completed)

## File Structure
```
├── auth.php            # Authentication logic and user session management
├── create_meeting.php  # Handles meeting creation
├── dashboard.php       # Main dashboard interface
├── data.json           # Data storage (users, meetings)
├── delete_meeting.php  # Handles meeting deletion
├── edit_meeting.php    # Meeting editing interface
├── index.php           # Landing page
├── login.php           # Login page
├── logout.php          # Logout handler
├── search_meetings.php # Meeting search functionality
├── signup.php          # User registration
├── storage.php         # Data storage abstraction
├── update_meeting.php  # Handles meeting updates
└── update_meeting_status.php # Updates meeting status
```

## Security Features
- Session-based authentication
- Input validation and sanitization
- Secure password hashing
- CSRF protection
- Output escaping to prevent XSS

## Technical Implementation Details

### Data Storage
The application uses a JSON-based storage system with the following structure:
- Users are stored with unique IDs and UUIDs
- Meetings reference user IDs for ownership
- All data is persisted in `data.json`

### Authentication Flow
1. User registers with email and password
2. Credentials are hashed and stored
3. Session is created upon successful login
4. Session is validated on protected routes
5. Session is destroyed on logout

### Meeting Management
- Meetings are associated with both the creator and participant
- Meeting status is automatically updated based on current time
- Users can only modify their own meetings
- All meeting operations are validated server-side

## Potential Improvements
1. Implement email notifications for meeting invitations
2. Add calendar integration (Google Calendar, Outlook)
3. Implement recurring meetings
4. Add user profiles with additional information
5. Implement a proper database system for better scalability
6. Add unit and integration tests
7. Implement password reset functionality
8. Add user roles and permissions

## Setup Instructions
1. Ensure PHP is installed on the server
2. Place all files in a web-accessible directory
3. Make sure the web server has write permissions for `data.json`
4. Access the application through a web browser

## Conclusion
The Meeting Scheduler application provides a solid foundation for managing meetings between users. Its simple yet effective design makes it easy to use while maintaining essential security features. The modular architecture allows for future expansion and additional features as needed.
