# Chuck Norris Jokes Block

A Moodle block that displays random Chuck Norris jokes from the Chuck Norris API. The block is available on both web and mobile app.

## Features

- Displays random Chuck Norris jokes
- Supports joke categories
- Works on web and mobile app
- Configurable per block instance

## Requirements

- Moodle 4.5 (405) to 5.10 (510)
- PHP 7.4 or higher
- Internet connection (for API calls)

## Installation

1. Copy the `chuck` folder to your Moodle `blocks/` directory
2. Log in as an administrator
3. Go to Site administration > Notifications
4. Complete the installation process

## Usage

1. Turn editing on in your course or dashboard
2. Click "Add a block" and select "Chuck Norris Jokes"
3. Configure the block instance to select a joke category (optional)
4. The block will display a random joke from the selected category

## Configuration

Each block instance can be configured with:
- **Joke category**: Select a specific category of jokes (optional, defaults to random)

## API

This plugin uses the [Chuck Norris API](https://api.chucknorris.io/) to fetch jokes.

## Testing

Unit tests are included in the `tests/` directory. Run them using:

```bash
vendor/bin/phpunit blocks/chuck/tests/
```

## License

MIT License - see [LICENSE](LICENSE) file for details.

## Copyright

Copyright (c) 2026 David Castro
