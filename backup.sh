#!/bin/bash

# ShowHeaders.com Backup Script
# Usage: ./backup.sh [title]
# Example: ./backup.sh "pre-monetization"

# Set script directory as the project root
SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
PROJECT_NAME="showheaders"
BACKUP_DIR="$SCRIPT_DIR/backups"
TIMESTAMP=$(date +"%Y%m%d_%H%M%S")

# Get the title parameter (default to "backup" if not provided)
TITLE=${1:-"backup"}

# Clean the title to make it filesystem-safe
CLEAN_TITLE=$(echo "$TITLE" | tr ' ' '_' | tr -cd '[:alnum:]_-')

# Create backup filename
BACKUP_FILENAME="${PROJECT_NAME}_${CLEAN_TITLE}_${TIMESTAMP}.tar.gz"
BACKUP_PATH="$BACKUP_DIR/$BACKUP_FILENAME"

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Function to print colored output
print_status() {
    echo -e "${BLUE}[INFO]${NC} $1"
}

print_success() {
    echo -e "${GREEN}[SUCCESS]${NC} $1"
}

print_warning() {
    echo -e "${YELLOW}[WARNING]${NC} $1"
}

print_error() {
    echo -e "${RED}[ERROR]${NC} $1"
}

# Function to check if command exists
command_exists() {
    command -v "$1" >/dev/null 2>&1
}

# Check for required commands
if ! command_exists tar; then
    print_error "tar command not found. Please install tar."
    exit 1
fi

if ! command_exists gzip; then
    print_error "gzip command not found. Please install gzip."
    exit 1
fi

# Print script header
echo "=================================================="
echo "         ShowHeaders.com Backup Script           "
echo "=================================================="
print_status "Project: $PROJECT_NAME"
print_status "Title: $TITLE"
print_status "Timestamp: $TIMESTAMP"
print_status "Backup file: $BACKUP_FILENAME"
echo ""

# Create backup directory if it doesn't exist
if [ ! -d "$BACKUP_DIR" ]; then
    print_status "Creating backup directory: $BACKUP_DIR"
    mkdir -p "$BACKUP_DIR"
fi

# Change to project directory
cd "$SCRIPT_DIR" || {
    print_error "Failed to change to project directory: $SCRIPT_DIR"
    exit 1
}

# Files and directories to include in backup
INCLUDE_FILES=(
    "*.php"
    "*.html"
    "*.css"
    "*.js"
    "*.md"
    "*.txt"
    ".gitignore"
    "*.json"
    "*.yml"
    "*.yaml"
)

# Files and directories to exclude from backup
EXCLUDE_PATTERNS=(
    "--exclude=backups"
    "--exclude=logs"
    "--exclude=.git"
    "--exclude=.DS_Store"
    "--exclude=Thumbs.db"
    "--exclude=*.tmp"
    "--exclude=*.temp"
    "--exclude=*.log"
    "--exclude=node_modules"
    "--exclude=vendor"
    "--exclude=.vscode"
    "--exclude=.idea"
)

print_status "Starting backup process..."

# Count files before backup
FILE_COUNT=$(find . -name "*.php" -o -name "*.html" -o -name "*.css" -o -name "*.js" -o -name "*.md" -o -name "*.txt" -o -name ".gitignore" -o -name "*.json" | grep -v -E "(backups|logs|\.git)" | wc -l)
print_status "Found $FILE_COUNT files to backup"

# Create the backup
print_status "Creating compressed backup..."

# Use tar with compression
tar -czf "$BACKUP_PATH" \
    "${EXCLUDE_PATTERNS[@]}" \
    --exclude="$BACKUP_FILENAME" \
    . 2>/dev/null

# Check if backup was successful
if [ $? -eq 0 ] && [ -f "$BACKUP_PATH" ]; then
    # Get backup file size
    if command_exists du; then
        BACKUP_SIZE=$(du -h "$BACKUP_PATH" | cut -f1)
    else
        BACKUP_SIZE="unknown"
    fi
    
    print_success "Backup created successfully!"
    print_success "Location: $BACKUP_PATH"
    print_success "Size: $BACKUP_SIZE"
    
    # List contents of backup for verification
    print_status "Backup contents:"
    tar -tzf "$BACKUP_PATH" | head -20
    
    TOTAL_FILES=$(tar -tzf "$BACKUP_PATH" | wc -l)
    if [ "$TOTAL_FILES" -gt 20 ]; then
        print_status "... and $((TOTAL_FILES - 20)) more files"
    fi
    print_status "Total files in backup: $TOTAL_FILES"
    
else
    print_error "Backup failed!"
    exit 1
fi

# Show backup directory contents
echo ""
print_status "All backups in $BACKUP_DIR:"
ls -lah "$BACKUP_DIR"/*.tar.gz 2>/dev/null | tail -10

# Cleanup old backups (keep last 10)
BACKUP_COUNT=$(ls -1 "$BACKUP_DIR"/*.tar.gz 2>/dev/null | wc -l)
if [ "$BACKUP_COUNT" -gt 10 ]; then
    print_warning "Found $BACKUP_COUNT backups. Cleaning up old backups (keeping last 10)..."
    ls -t "$BACKUP_DIR"/*.tar.gz | tail -n +11 | xargs rm -f
    print_success "Cleanup completed"
fi

echo ""
echo "=================================================="
print_success "Backup process completed successfully!"
echo "=================================================="

# Show restore instructions
echo ""
print_status "To restore this backup, use:"
echo "  tar -xzf \"$BACKUP_PATH\" -C /path/to/restore/directory"
echo ""
print_status "To view backup contents:"
echo "  tar -tzf \"$BACKUP_PATH\""
echo ""
