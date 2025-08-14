# Remote Images Plugin for Piwigo

## Description
This plugin enables Piwigo to display images that are not stored locally but on remote servers. When an image path in the database starts with "http", the image will be displayed directly from the remote server without using Piwigo's multi-size cache system.

## Features
- **Remote Image Support**: Display images stored on external servers
- **Direct URL Usage**: Images with http/https URLs in the database path field are used directly
- **No Local Cache**: Remote images bypass Piwigo's derivative generation and caching
- **Backward Compatibility**: Local images continue to work as before

## Installation
1. Copy the `RemoteImages` folder to your `plugins/` directory
2. Go to Administration → Plugins → Manage
3. Find "Remote Images" and click "Activate"

## Usage
To use remote images:

1. Add images to your Piwigo gallery with external URLs as the path
2. When the path field in the images table starts with "http://" or "https://", the plugin will automatically use the remote URL
3. No additional configuration is required

## Technical Details
The plugin hooks into Piwigo's URL generation system:
- `get_derivative_url` filter - for derivative images
- `get_src_image_url` filter - for original images

## Compatibility
- Piwigo 11.x and later
- PHP 7.0 and later

## License
This plugin is released under the same license as Piwigo (GPL v2 or later).