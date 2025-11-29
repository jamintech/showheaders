# ShowHeaders.com Backup Script

A comprehensive backup script for the ShowHeaders project that creates compressed archives with timestamps and descriptive titles.

## Usage

```bash
./backup.sh [title]
```

### Examples

```bash
# Basic backup
./backup.sh

# Backup with descriptive title
./backup.sh "pre-monetization"

# Backup before major changes
./backup.sh "before-api-implementation"

# Backup with spaces (will be converted to underscores)
./backup.sh "final version before launch"
```

## Features

- **Timestamped Archives**: Each backup includes date and time in the filename
- **Compression**: Uses gzip compression to minimize file size
- **Smart Exclusions**: Automatically excludes logs, git files, system files, and the backups directory itself
- **File Counting**: Shows how many files are being backed up
- **Content Verification**: Lists backup contents for verification
- **Automatic Cleanup**: Keeps only the last 10 backups to save disk space
- **Colored Output**: Easy-to-read status messages with color coding
- **Restore Instructions**: Provides commands to restore backups

## Backup Location

Backups are stored in the `backups/` directory within your project folder:
```
/Users/bfrazier/projects/showheaders.com/backups/
```

## Filename Format

```
showheaders_[title]_YYYYMMDD_HHMMSS.tar.gz
```

Example: `showheaders_pre-monetization_20250705_153236.tar.gz`

## What's Included

- All PHP files (*.php)
- HTML files (*.html)
- CSS files (*.css) 
- JavaScript files (*.js)
- Documentation (*.md, *.txt)
- Configuration files (.gitignore, *.json, *.yml, *.yaml)

## What's Excluded

- `/backups/` directory
- `/logs/` directory
- `.git/` directory
- System files (.DS_Store, Thumbs.db)
- Temporary files (*.tmp, *.temp, *.log)
- IDE files (.vscode/, .idea/)
- Dependencies (node_modules/, vendor/)

## Restoring a Backup

To restore a backup to a new location:

```bash
# Extract to current directory
tar -xzf backups/showheaders_pre-monetization_20250705_153236.tar.gz

# Extract to specific directory
tar -xzf backups/showheaders_pre-monetization_20250705_153236.tar.gz -C /path/to/restore/

# List backup contents without extracting
tar -tzf backups/showheaders_pre-monetization_20250705_153236.tar.gz
```

## Automatic Cleanup

The script automatically:
- Keeps the 10 most recent backups
- Removes older backups to save disk space
- Shows a warning when cleanup occurs

## Requirements

- bash shell
- tar command
- gzip command

These are standard on macOS and most Linux distributions.
