# IP Address & Subnetting Calculator

A beginner-friendly IPv4 subnetting web application built with PHP, HTML, CSS, JavaScript, and JSON file storage.

## Features
- Validate IPv4 addresses and CIDR prefixes (`/0` through `/32`).
- Calculate network address, subnet mask, wildcard mask, broadcast address, total addresses, usable host count, and host range.
- Show binary representations of the IP address and subnet mask.
- Handle `/31` point-to-point and `/32` single-address prefixes separately.
- Save the latest 20 calculations in `data/history.json`.
- Copy results, download results as TXT, and clear calculation history.
- Responsive interface for desktop and mobile.

## Requirements
- PHP 8.0 or later recommended.
- A local PHP server such as PHP's built-in development server, XAMPP, or WAMP.
- A modern web browser.

## Run using PHP built-in server
1. Extract the ZIP file.
2. Open a terminal in the `ip_subnet_calculator` project folder.
3. Run:

   ```bash
   php -S localhost:8000
   ```

4. Open `http://localhost:8000` in your browser.

Do not open `index.php` directly as a file. PHP must run through a server.

## Run using XAMPP
1. Copy the `ip_subnet_calculator` folder into XAMPP's `htdocs` directory.
2. Start Apache from the XAMPP Control Panel.
3. Visit `http://localhost/ip_subnet_calculator/`.

## JSON storage
Calculation history is stored in `data/history.json`. The web server needs permission to write to this file and its containing folder. The API uses file locking when writing history.

## Important notes
- This tool calculates IPv4 networks only; it does not calculate IPv6.
- `/31` is treated as a point-to-point network where both addresses can be used as endpoints.
- `/32` represents one individual address.
- JSON file storage is intended for classroom prototypes and low-volume local use, not concurrent production systems.
- For a real deployment, add authentication, CSRF protection, stricter access controls, and a database designed for concurrent writes.
