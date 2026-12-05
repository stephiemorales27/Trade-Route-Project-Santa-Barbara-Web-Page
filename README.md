# Santa Barbara Trade Route: Web Platform for Local Businesses

A website built for a university community service project (TCU) to help local restaurants and businesses in Santa Barbara, Costa Rica, become easier to find, contact and visit.

**Role:** Programming Assistant, Web Development (Fundación SIFAIS, June to August 2023)

---

## The problem

Local businesses along the Santa Barbara trade route had little online presence. Visitors had no single place to:

- find which restaurants and businesses were part of the route and what they offered
- check the weather before planning a visit
- get a location or page link easily on their phone
- contact the organizers without writing from their own email app

The organizers needed something simple that worked on any device and that non-technical staff could receive messages from.

## The solution

I built a responsive website that puts everything a visitor needs in one place:

| Need | What I built |
|---|---|
| Discover the businesses | A restaurant directory with details for each place ([add number] listed) |
| Plan the visit | A weather page using the OpenWeatherMap API |
| Share or reach a location quickly | A QR code generator |
| Ask questions | A contact form that sends the message by email using PHP and PHPMailer |
| Quick chat | A WhatsApp button that opens a direct conversation |
| Use it on a phone | A responsive layout built with [Bootstrap / Materialize: keep only the one you used] |

## How it works

- **Front end:** HTML5, CSS3, JavaScript and [Bootstrap / Materialize].
- **Weather:** the page calls the OpenWeatherMap API and shows the current conditions.
- **Contact form:** the form posts to a PHP script that validates the input and sends the email through PHPMailer using Gmail SMTP.

## Security decisions

The first version had credentials written directly in the code. After reviewing it, I changed it so that the project is safe to publish:

- SMTP credentials and the destination email are stored in `config.php`, which is **excluded from GitHub** with `.gitignore`. A `config.example.php` shows the expected format.
- The weather API key is stored in `keyclima.js` (also ignored), with a `keyclima.example.js` template.
- Form inputs are sanitized with `htmlspecialchars` and the email is validated with `filter_var`.
- Attachments are limited to images of up to 2 MB.
- Error details are written to the server log and never shown to visitors.

## Project structure

```
Trade-Route-Project-Santa-Barbara-Web-Page/
├── css/                  # Stylesheets
├── js/                   # JavaScript
├── fonts/
├── PHPMailer/            # Email library (not modified)
├── contact/              # Contact form and sendmail.php
├── Restaurants of Santa Barbara and Elements/
└── Weather and QR Code Applications/
```

## How to run it locally

1. Clone the repository:
   ```bash
   git clone https://github.com/stephiemorales27/Trade-Route-Project-Santa-Barbara-Web-Page.git
   ```
2. Place the folder in the `htdocs` directory of XAMPP (or `www` in WAMP/MAMP) and start Apache.
3. Create `config.php` next to `sendmail.php`, using `config.example.php` as a model:
   ```php
   <?php
   return [
       'smtp_user' => 'your-email@gmail.com',
       'smtp_pass' => 'your-gmail-app-password',
       'to_email'  => 'where-messages-should-arrive@example.com',
   ];
   ```
4. Copy `keyclima.example.js` to `keyclima.js` and add your own OpenWeatherMap API key.
5. Open `http://localhost/Trade-Route-Project-Santa-Barbara-Web-Page`.

## What I learned

- Turning a community's need into a concrete list of features.
- Connecting a front end to a PHP back end that sends email.
- Protecting credentials in a public repository.
- Building a site that staff without technical knowledge can receive messages from.


## License

MIT License.

---
*Built by [Stephanie Morales Villalobos](https://github.com/stephiemorales27).*
