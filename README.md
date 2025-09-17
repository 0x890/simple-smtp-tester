# SMTP Tester

A modern, web-based SMTP testing tool built with PHP, Slim Framework, and PHPMailer. Test your SMTP server configurations quickly and easily with a clean, responsive interface.

## Features

- 🚀 **Easy-to-use web interface** - Clean, responsive design that works on desktop and mobile
- 🔒 **Multiple encryption support** - TLS, SSL, and unencrypted connections
- 🔐 **Authentication support** - Test both authenticated and non-authenticated SMTP servers
- 📧 **Real email testing** - Send actual test emails to verify your configuration
- 🐳 **Docker ready** - Production-ready containerized deployment
- ⚡ **Real-time feedback** - Instant connection status and detailed error reporting
- 🛡️ **Secure by default** - Runs as non-root user with proper security measures

## Requirements

### Local Installation
- PHP 8.0 or higher
- Composer

### Docker Installation
- Docker
- Docker Compose

## Installation & Usage

### Option 1: Docker (Recommended)

1. Clone or download this project:
   ```bash
   git clone <repository-url>
   cd smtptester
   ```

2. Build and run with Docker Compose:
   ```bash
   docker compose up --build
   ```

3. Open your browser and navigate to `http://localhost:8080`

**Useful Docker commands:**
```bash
# Stop the application
docker compose down

# Run in background
docker compose up -d

# View logs
docker compose logs -f

# Rebuild after changes
docker compose up --build
```

### Option 2: Local PHP Installation

1. Clone or download this project
2. Install dependencies:
   ```bash
   composer install
   ```
3. Start the development server:
   ```bash
   composer start
   ```
   Or manually:
   ```bash
   php -S localhost:8080 -t public
   ```
4. Open your browser and navigate to `http://localhost:8080`

## How to Use

1. **Fill in your SMTP configuration:**
   - **SMTP Host**: Your SMTP server (e.g., smtp.gmail.com)
   - **Port**: Usually 587 for TLS, 465 for SSL, 25 for no encryption
   - **Use SMTP Authentication**: Check if your server requires authentication
   - **Username**: Your email address (if authentication is enabled)
   - **Password**: Your email password or app password (if authentication is enabled)
   - **Encryption**: Choose TLS, SSL, or None
   - **From Email**: The sender's email address
   - **To Email**: The recipient's email address

2. **Click "Test SMTP Connection"** to send a test email

3. **Review the results** - you'll see detailed feedback including connection status, authentication method used, and any errors

## Common SMTP Settings

### Gmail
- **Host**: `smtp.gmail.com`
- **Port**: `587`
- **Encryption**: `TLS (STARTTLS)`
- **Authentication**: `Yes`
- **Note**: Use an App Password instead of your regular password
- [How to generate App Password](https://support.google.com/accounts/answer/185833)

### Outlook/Hotmail
- **Host**: `smtp-mail.outlook.com`
- **Port**: `587`
- **Encryption**: `TLS (STARTTLS)`
- **Authentication**: `Yes`

### Yahoo Mail
- **Host**: `smtp.mail.yahoo.com`
- **Port**: `587` (TLS) or `465` (SSL)
- **Encryption**: `TLS` or `SSL`
- **Authentication**: `Yes`

### Local Testing (MailHog)
- **Host**: `localhost` or `mailhog`
- **Port**: `1025`
- **Encryption**: `None`
- **Authentication**: `No`
- **Note**: Perfect for development testing without sending real emails

## Security Notes

- Never commit real passwords to version control
- Use environment variables for sensitive data in production
- Consider using app-specific passwords when available
- This tool is intended for testing purposes only

## File Structure

```
smtptester/
├── composer.json          # PHP dependencies
├── composer.lock          # Dependency lock file
├── public/
│   └── index.php          # Main application file
├── templates/
│   └── index.html         # HTML form template
├── Dockerfile             # Docker container configuration
├── docker-compose.yml     # Docker Compose configuration
├── .dockerignore          # Files to exclude from Docker build
└── README.md             # This file
```

## Docker Configuration

The application includes a production-ready Docker setup:

- **Base Image**: PHP 8.3 Alpine (lightweight and secure)
- **Security**: Runs as non-root user
- **Health Checks**: Automatic container health monitoring
- **Networking**: Isolated Docker network
- **Restart Policy**: Automatically restarts unless stopped manually

### Environment Variables

You can customize the Docker deployment using environment variables in `docker-compose.yml`:

- `PHP_MEMORY_LIMIT`: PHP memory limit (default: 128M)

## Troubleshooting

### Common Issues

**"Failed to connect to SMTP server"**
- Verify the SMTP host and port are correct
- Check if your firewall blocks outgoing connections on the specified port
- Ensure the SMTP server is accessible from your network

**"SMTP Authentication failed"**
- Double-check your username and password
- For Gmail, use an App Password instead of your regular password
- Verify that SMTP authentication is enabled on your mail server
- Check if two-factor authentication affects your login

**"Certificate/TLS errors"**
- Try different encryption settings (TLS vs SSL vs None)
- Some servers require specific ports for encrypted connections
- Verify your server supports the chosen encryption method

**"Connection timeout"**
- Check if the SMTP server is accessible
- Try using a different port (25, 465, 587)
- Verify your network allows outbound SMTP connections

### Docker Issues

If you encounter build errors with the sockets extension:
- The Dockerfile includes `linux-headers` to resolve compilation issues
- Try rebuilding: `docker compose up --build`
- Clear Docker cache: `docker system prune -a`

## Development

### Adding Features
The application structure is straightforward:
- **Routes**: Defined in `public/index.php`
- **SMTP Logic**: `testSmtp()` function in the same file
- **Frontend**: Single-page application in `templates/index.html`

### Running Tests
```bash
# Install dev dependencies
composer install

# Run PHPUnit tests
./vendor/bin/phpunit

# Or use composer script
composer test
```

## API Documentation

### POST /test
Test SMTP connection and send email.

**Request Body** (form-data):
- `host` (string): SMTP server hostname
- `port` (integer): SMTP server port
- `useAuth` (string): "on" if authentication required
- `username` (string): SMTP username
- `password` (string): SMTP password
- `encryption` (string): "tls", "ssl", or "none"
- `from_email` (string): Sender email address
- `from_name` (string): Sender display name
- `to_email` (string): Recipient email address
- `subject` (string): Email subject
- `body` (string): Email body content

**Response**:
```json
{
  "success": true|false,
  "message": "Status message",
  "error": "Error details (if failed)",
  "details": {
    "host": "smtp.example.com",
    "port": 587,
    "encryption": "tls",
    "authentication": "Yes|No",
    "from": "sender@example.com",
    "to": "recipient@example.com"
  }
}
```

## Dependencies

- **PHP 8.0+**: Modern PHP with strong typing and performance
- **Slim Framework 4**: Lightweight, fast PHP framework
- **PHPMailer 6.8+**: Robust email sending library with SMTP support
- **PSR-7**: HTTP message interfaces for standardized request/response handling

## Contributing

1. Fork the repository
2. Create a feature branch: `git checkout -b feature-name`
3. Make your changes and test thoroughly
4. Commit your changes: `git commit -am 'Add feature'`
5. Push to the branch: `git push origin feature-name`
6. Submit a pull request

## License

This project is open source. Feel free to use, modify, and distribute according to your needs.

## Support

For issues, questions, or contributions:
1. Check the troubleshooting section above
2. Review common SMTP server requirements
3. Open an issue on GitHub with detailed information about your problem