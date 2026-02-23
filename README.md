# SMS.com - SMS Management System

A PHP-based SMS management system developed by Edwin Francis (TheG7 Inc).

## Overview

This is a comprehensive SMS management platform built with PHP and Smarty templating engine. The system supports multiple user roles including admin and user interfaces, with multilingual support and customizable templates.

## Features

- **Multi-role System**: Admin and user interfaces with separate access controls
- **Multilingual Support**: Dynamic language switching (English by default)
- **Template Engine**: Powered by Smarty BC for flexible templating
- **Domain-based Configuration**: Supports multiple domain configurations
- **Installation Wizard**: Automated setup process for new installations

## Project Structure

```
sms.com/
├── _admin_/           # Admin interface files
├── _user_/            # User interface files
├── configs/           # Configuration files
├── data/              # Data storage
├── includes/          # Common includes
├── install/           # Installation wizard
├── lang/              # Language files
├── libs/              # Library files
├── logs/              # Log files
├── private/           # Private files
├── private_html/      # Private HTML files
├── public_html/       # Public HTML files
├── templates/         # Template files
├── cls/               # Class files
├── index.php          # Main entry point
└── .htaccess          # Apache configuration
```

## Requirements

- PHP 7.0 or higher
- MySQL/MariaDB database
- Apache web server with mod_rewrite
- Smarty BC templating engine

## Installation

1. Clone or download the project to your web server
2. Ensure all directories have proper permissions
3. Access the application through your web browser
4. Follow the installation wizard at `/install/`
5. Configure your domain settings in the database

## Configuration

The system uses domain-based configuration stored in the `configs` database table. Each domain can have its own:
- Template directory
- Edition settings
- Language preferences

## Author

**Edwin Francis**  
TheG7 Inc  
Email: edwin@ja.ac.ug  
Copyright: 2013 - 2025

## License

Copyright © Edwin Francis, TheG7 Inc. All rights reserved.

## Support

For support and inquiries, please contact edwin@ja.ac.ug
