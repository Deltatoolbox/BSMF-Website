# BSMF Battalion Website

This is the official website for the BSMF Battalion - Very Special Operators.

## Features

### PHP-Based System
The website now runs on PHP instead of static HTML, enabling dynamic content management.

### News System
- News are stored as `.txt` files in the `news/` directory
- First line of each file is the title
- Rest of the file is the content
- Files are automatically sorted by modification date (newest first)
- To add news: Simply create a new `.txt` file in the `news/` folder

### Gallery System
- Images are automatically loaded from the `images/gallery/` directory
- Supported formats: JPG, JPEG, PNG, GIF, WEBP
- Images are displayed in a responsive grid layout
- Click on any image to open it in a lightbox
- To add images: Simply upload them to the `images/gallery/` folder

### Structure
```
/workspace/
├── index.php          # Main website file
├── style.css          # Stylesheet
├── news/              # News articles directory
│   └── *.txt          # News text files
└── images/
    └── gallery/       # Gallery images directory
        └── *.(jpg|png|gif|webp)  # Image files
```

## Usage

1. **Adding News**: Create a `.txt` file in the `news/` directory. First line is the title, rest is content.
2. **Adding Gallery Images**: Upload images to `images/gallery/` directory.
3. **Server Requirements**: PHP 7.0 or higher

## Running the Website

To run the website locally:
```bash
php -S localhost:8000
```

Then open `http://localhost:8000` in your browser.