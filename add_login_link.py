import os
import glob

# Get all html and php files in the CAWE website folder
files = glob.glob('/Applications/MAMP/htdocs/cawe-website/*.html') + glob.glob('/Applications/MAMP/htdocs/cawe-website/*.php')

# We only want to add it if it's not already there and if the footer exists
for f in files:
    if f.endswith('login.php') or f.endswith('admin.php') or f.endswith('db.php'):
        continue
    with open(f, 'r') as file:
        content = file.read()
    
    old_str = 'Affiliated with Federal University Dutse\n      </div>'
    new_str = 'Affiliated with Federal University Dutse | <a href="login.php" style="color: var(--primary-teal); text-decoration: none;">Admin Login</a>\n      </div>'
    
    if old_str in content:
        content = content.replace(old_str, new_str)
        with open(f, 'w') as file:
            file.write(content)
