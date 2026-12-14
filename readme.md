My PHP Website



A lightweight, multi-page PHP website demonstrating reusable layout components (header.php and footer.php), server-side dynamic content, and secure form handling with basic sanitization.



Features



• Reusable Layout Architecture: Uses PHP include statements to share the navigation bar and footer across multiple pages without duplicating HTML.

• Dynamic Server Content: Displays real-time server timestamps and auto-updating copyright years.

• Working Contact Form: Processes POST requests on contact.php with input trimming and htmlspecialchars() sanitization to prevent XSS.

• Responsive Styling: Clean, flexbox-based layout styled with vanilla CSS.



Limitations \& Notes



• No Database Persistence: The contact form validates and displays a confirmation message on submission, but messages are not stored in a database or sent via email.

• Hosting Compatibility: Because this project executes server-side PHP code, it cannot be hosted on static-only platforms like GitHub Pages and requires a PHP-supported web server.


[click to view](https://minshida-latheef.github.io/my-php-site/)


License



This project is open-source and available under the MIT License.

