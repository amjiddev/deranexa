#!/usr/bin/env python3
"""
Color Theme Replacement Script
Replaces all orange colors with Deep Blue & Black theme
"""

import os
import re
from pathlib import Path

# Color mappings
COLOR_REPLACEMENTS = {
    '#FF6036': '#0F6FD8',
    '#F96037': '#0F6FD8',
    '#F38B5C': '#0F6FD8',
    '#F48B5C': '#0F6FD8',
    '#FF5B2E': '#0F6FD8',
    '#E5552E': '#084BB8',
    '#e5552e': '#084BB8',
    '#FCE2D6': '#E3F2FF',
    '#404959': '#1A1F2E',
    'rgba(244, 139, 92': 'rgba(15, 111, 216',  # Orange transparency
    'rgba(#F38B5C': 'rgba(#0F6FD8',
    'rgba(#F96037': 'rgba(#0F6FD8',
}

# File extensions to process
EXTENSIONS = ['.blade.php', '.php', '.html', '.css', '.scss', '.js', '.vue']

# Directories to process
DIRECTORIES = ['resources', 'public']

# Exclude patterns
EXCLUDE_PATTERNS = ['node_modules', 'vendor', '.git', 'dist', 'build']

def should_process(file_path):
    """Check if file should be processed"""
    path_str = str(file_path).lower()
    
    # Check extension
    if not any(file_path.name.endswith(ext) for ext in EXTENSIONS):
        return False
    
    # Check exclusions
    for exclude in EXCLUDE_PATTERNS:
        if exclude.lower() in path_str:
            return False
    
    return True

def process_file(file_path):
    """Process a single file"""
    try:
        # Read file
        with open(file_path, 'r', encoding='utf-8', errors='ignore') as f:
            content = f.read()
        
        original_content = content
        replacement_count = 0
        
        # Apply replacements
        for old_color, new_color in COLOR_REPLACEMENTS.items():
            if old_color in content:
                content = content.replace(old_color, new_color)
                replacement_count += content.count(new_color) - original_content.count(new_color)
        
        # Write back if changed
        if content != original_content:
            with open(file_path, 'w', encoding='utf-8') as f:
                f.write(content)
            return True, replacement_count
        
        return False, 0
    
    except Exception as e:
        print(f"Error processing {file_path}: {e}")
        return False, 0

def main():
    """Main function"""
    print("=" * 80)
    print("🎨 DeraNexa Color Theme Replacement Script")
    print("Replacing Orange Colors with Deep Blue & Black Theme")
    print("=" * 80)
    print()
    
    total_files = 0
    updated_files = 0
    total_replacements = 0
    
    # Process directories
    for directory in DIRECTORIES:
        dir_path = Path(directory)
        if not dir_path.exists():
            continue
        
        print(f"📂 Processing: {directory}/")
        print("-" * 80)
        
        for file_path in dir_path.rglob('*'):
            if file_path.is_file() and should_process(file_path):
                total_files += 1
                updated, count = process_file(file_path)
                
                if updated:
                    updated_files += 1
                    total_replacements += count
                    rel_path = file_path.relative_to('.')
                    print(f"✓ {rel_path}")
        
        print()
    
    # Summary
    print("=" * 80)
    print("✅ Replacement Complete!")
    print("=" * 80)
    print(f"Total files scanned:      {total_files}")
    print(f"Files updated:            {updated_files}")
    print(f"Total replacements made:  {total_replacements}")
    print()
    print("🎨 New Color Theme Applied:")
    print("  • Primary Blue:       #0F6FD8")
    print("  • Active Blue:        #084BB8")
    print("  • Dark Black:         #1A1F2E")
    print("  • Light Blue:         #E3F2FF")
    print()
    print("✨ All orange colors have been successfully replaced!")
    print("=" * 80)

if __name__ == '__main__':
    main()
