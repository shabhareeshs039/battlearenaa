# BATTLE ARENA — Gaming Tournament Registration
BCSL504 Web Technology Lab, Assignment 2
Shabhareesh.S · 5th Semester CSE · PES Institute of Technology & Management

## Aim
Develop an online registration form using HTML, CSS, JavaScript, jQuery and PHP. On submit, display the entered data in a styled browser result page.

## Project files
- index.html: esports landing page, game cards, registration form, rules, live preview.
- style.css: dark esports theme, responsive grid, locally hosted fonts, print styles.
- script.js: JavaScript validation and printing; jQuery conditional fields, progress and live preview.
- submit.php: retrieves POST values, validates game/mode, roster size and other fields; escapes all displayed user input; renders a registration summary and demonstration pass.
- images/arena.png: original AI-generated esports arena hero artwork.
- fonts/ and vendor/: bundled licensed fonts and jQuery, with license texts.

## Run on Windows with XAMPP
1. Download XAMPP from https://www.apachefriends.org/ if needed.
2. Extract the ZIP into a folder named battle-arena.
3. Move the whole folder into C:\xampp\htdocs\battle-arena. Check index.html and submit.php are directly inside battle-arena, not in another nested folder.
4. Start Apache in XAMPP Control Panel. MySQL is not needed.
5. Open http://localhost/battle-arena/ in your browser.
6. Use Fill sample data, tick the confirmation, and submit. Check that submit.php shows a formatted player pass.
7. To edit, open the battle-arena folder using VS Code. Do not use Live Server to execute PHP.

If PHP is already installed and on your PATH, instead run this command from the extracted directory:
    php -S localhost:8000
Then visit http://localhost:8000/.

## Cloud hosting (PHP required)
1. Visit https://www.infinityfree.com/ and create a hosting account with a free subdomain.
2. Open its File Manager and the htdocs directory for your domain.
3. Upload index.html, style.css, script.js, submit.php and the complete images, fonts and vendor folders into htdocs. Preserve their structure. README.md is for you and need not be hosted.
4. Open the provided website URL; if a default placeholder page loads, check the index files in htdocs.
5. Enable or verify HTTPS using your provider's SSL options.
6. Submit fictional sample data from the live site, and ensure the PHP result loads. Copy the actual URL for your report. GitHub Pages is not a PHP host.

## Demonstration checklist
- Open the home page. Select a game card, then check that the dropdown changes.
- Choose Valorant: five-player team is selected and four teammate fields are shown.
- Choose BGMI/Free Fire: Solo, Duo or Squad are available. Duo requires one teammate; Squad requires three.
- Select Solo: teammate fields are hidden.
- Try an empty form: required fields are blocked. Try a repeated gamer tag: PHP rejects repeated roster entries.
- Fill sample data, check confirmation and submit the sample squad.
- Verify every submitted field in the formatted PHP summary and the roster.
- Use Print / Save PDF and New registration.
- Test at a narrow mobile width.
- Take screenshots of the home page, form and successful result from your real hosted URL.

## Viva notes
- HTML uses a form with method="post" and action="submit.php".
- CSS controls responsive layout and presentation.
- JavaScript validates inputs and provides a print function.
- jQuery listens for game/mode selection, updates teammate fields, progress and preview.
- PHP reads $_POST, checks compatible selections and team members, and displays safely with htmlspecialchars.
- The pass ID is generated with random_bytes as a demo reference, not a genuine ticket or database record.

## Scope and privacy
This is an academic demonstration, not an official tournament or affiliated game event. No payment, database, or real event booking is implemented. The barcode-like texture is decorative, not scannable. Use fictional details when testing. Hosting services can log traffic even though this project does not intentionally store data. Customize the code and understand it for your individual assignment.
