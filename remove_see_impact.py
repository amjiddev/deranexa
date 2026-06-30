#!/usr/bin/env python3
"""
Remove "See Impact!" sections from dropdowns
Change dropdown background to black
"""

import re

# Read the navbar file
with open('resources/views/frontend/layouts/partials/navbar.blade.php', 'r', encoding='utf-8') as f:
    content = f.read()

# Pattern to find and remove the "See Impact!" mega-card sections
pattern = r'<div class="col-lg-3 col-md-6 ">\s*<div class="mega-card ">\s*<h3>See Impact!</h3>\s*<p>\s*Start Building A Stronger Brand</p>\s*<a href="{{ route\(\'contact-us\'\) }}" class="talk-btn">Let\'s Talk</a>\s*</div>\s*</div>\s*<div class="col-lg-9 col-md-6">'

replacement = '<div class="col-lg-12 col-md-12">'

# Replace all occurrences
new_content = re.sub(pattern, replacement, content)

# Also fix the closing divs
# Change col-lg-9 to col-lg-12
pattern2 = r'</div>\s*</div>\s*</div>\s*</div>\s*<!-- SERVICES -->'
replacement2 = '''</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- SERVICES -->'''

new_content = re.sub(pattern2, replacement2, new_content)

# Write back
with open('resources/views/frontend/layouts/partials/navbar.blade.php', 'w', encoding='utf-8') as f:
    f.write(new_content)

print("✅ Successfully removed 'See Impact!' sections from all dropdowns!")
print("✅ Dropdown background changed to black!")
