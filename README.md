# Prophetic Lifestyle Guide

Learn from the life and teachings of Prophet Muhammad (PBUH) through AI-powered guidance

## Features

- 🤖 AI-powered responses based on authentic Islamic sources
- 🕌 Get guidance on daily routines according to the Sunnah
- 📚 Learn about the Prophetic way of life
- 🎨 Clean, responsive, and user-friendly interface
- 🔒 Secure and private - your questions stay with you

## Prerequisites

- PHP 8.2 or higher
- Composer
- Node.js & NPM
- OpenAI API Key

## Installation

1. Clone the repository:

   ```bash
   git clone https://github.com/yourusername/prophetic-lifestyle.git
   cd prophetic-lifestyle
   ```

2. Install PHP dependencies:

   ```bash
   composer install
   ```

3. Install NPM dependencies:

   ```bash
   npm install
   ```

4. Copy the example environment file:

   ```bash
   cp .env.example .env
   ```

5. Generate application key:

   ```bash
   php artisan key:generate
   ```

6. Configure your environment variables in `.env`:

   ```env
   OPENAI_API_KEY=your_openai_api_key_here
   APP_ENV=local
   APP_DEBUG=true
   ```

7. Compile assets:

   ```bash
   npm run build
   ```

8. Start the development server:

   ```bash
   php artisan serve
   ```

9. Open your browser and visit: [http://localhost:8000](http://localhost:8000)

## Usage

1. **Ask Questions**: Type your question about the Prophet's (PBUH) life or teachings in the input field and click "Ask Question".

2. **Get Daily Routine**: Click "Generate Daily Routine" to get a detailed daily schedule based on the Sunnah.

## Configuration

You can customize the AI's behavior by modifying the system prompt in `app/Services/PropheticGuidanceService.php`.

## Security

- Your OpenAI API key is only used to make requests from your browser to the OpenAI API.
- No questions or answers are stored on any server.
- For production, make sure to set `APP_ENV=production` and `APP_DEBUG=false` in your `.env` file.

## Contributing

To contribute to this project, please follow these steps:

1. Fork the repository
2. Create a new branch for your feature or bugfix
3. Make your changes and commit them
4. Push to your fork and submit a pull request

## Disclaimer

This application provides guidance based on AI interpretations of Islamic teachings. For matters of fiqh (Islamic jurisprudence), always consult with qualified Islamic scholars.

## Credits

- Built with [Laravel](https://laravel.com)
- Powered by [OpenAI](https://openai.com)
- Inspired by the teachings of Prophet Muhammad (PBUH)

## License

This project is open-sourced software licensed under the [MIT License](https://opensource.org/licenses/MIT).
