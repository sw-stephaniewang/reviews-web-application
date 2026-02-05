# Reviews Web Application

A small web application for submitting and viewing user reviews.  
Built as part of a course project and developed on top of a provided starter structure.


## Overview

A web application that allows users to submit and view reviews through a browser interface.  
The project runs locally using XAMPP and stores review data in a database.


## Design

The application follows a basic web application flow:
- A form collects user input
- Server-side code processes and validates submissions
- Review data is stored in a database
- Stored reviews are retrieved and displayed on the page


## Code Structure

- `index.php` handles page rendering and user interactions
- `includes/` contains shared PHP logic and database helpers
- `db/` stores database configuration and connection code
- `css/` contains styling for the web interface
- Additional folders organize user and poster-related functionality


## Technologies Used

- PHP
- HTML / CSS
- JavaScript (basic)
- MySQL
- XAMPP
  

## Notes on Provided Code

This project was built on top of an instructor-provided starter framework.  
I focused on adding application logic, connecting components, and modifying existing files rather than rewriting the entire structure.


## Possible Extensions

- Add user authentication and session handling
- Improve input validation and error feedback
- Add editing or deletion of existing reviews
- Deploy the application to a hosted environment
