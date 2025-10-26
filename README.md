# Simple PHP Blog Application

A simple, lightweight blog application built with PHP without database interaction. All blog posts are stored in a JSON file.

## Features

- ✨ Clean and modern UI with gradient design
- 📝 Create and publish blog posts
- 👁️ View all posts on the home page
- 📄 View individual blog posts
- 🎨 Responsive design for mobile and desktop
- 💾 File-based storage (no database required)
- ⚙️ Easily configurable

## Requirements

- PHP 7.4 or higher
- A web server (Apache, Nginx, or PHP built-in server)
- Write permissions for the `data` directory

## Installation

1. Clone or download this repository
2. Navigate to the project directory
3. Ensure the `data` directory has write permissions:
   ```bash
   chmod 777 data
   ```

## Usage

### Using PHP Built-in Server

Navigate to the project directory and run:

```bash
php -S localhost:8000
```

Then open your browser and visit:
```
http://localhost:8000
```

### Using Apache or Nginx

1. Set up a virtual host pointing to the project directory
2. Ensure the `data` directory is writable
3. Access the application through your configured domain

## Configuration

Edit `config.php` to customize your blog:

```php
return [
    'site_name' => 'My Simple Blog',      // Your blog name
    'author' => 'Blog Admin',             // Default author name
    'posts_per_page' => 10,                // Posts per page (future use)
    'storage_file' => __DIR__ . '/data/posts.json',  // Storage location
    'date_format' => 'F j, Y \a\t g:i A'  // Date display format
];
```

## File Structure

```
proy_final_seguridad/
├── config.php          # Configuration file
├── functions.php        # Core functions
├── index.php           # Home page (list all posts)
├── post.php            # Single post view
├── add.php             # Add new post form
├── styles.css          # Stylesheet
├── data/
│   └── posts.json      # Blog posts storage
└── README.md           # This file
```

## Features in Detail

### Home Page (`index.php`)
- Displays all blog posts in chronological order (newest first)
- Shows post excerpts (first 200 characters)
- Click on a post title to read the full content

### Add New Post (`add.php`)
- Form to create new blog posts
- Required fields: Title and Content
- Optional field: Author (defaults to configured author)
- Form validation to ensure required fields are filled

### View Single Post (`post.php`)
- Displays the full content of a single post
- Shows post meta information (author and date)
- Back button to return to home page

## Customization

### Styling
Edit `styles.css` to customize the appearance of your blog.

### Storage
All posts are stored in `data/posts.json`. The file structure is:

```json
[
  {
    "id": "unique_id",
    "title": "Post Title",
    "content": "Post content...",
    "author": "Author Name",
    "date": "2024-01-15 10:30:00",
    "timestamp": 1705317000
  }
]
```

## Security Notes

This is a simple blog application without authentication. For production use, consider:
- Adding authentication/authorization
- Implementing CSRF protection
- Adding input sanitization beyond what's provided
- Using a database for better security and performance

## License

This project is open source and available for personal or educational use.

