# AI log

## Tools used

- Claude (Anthropic)
- ChatGPT (OpenAI), to help us explain the code review

## What AI wrote

- 25 December 2026: Claude wrote the code for roles, fake users, login, role checks, the admin user pages and their tests, with a guide that explains them.
- Claude chose a hand-written login instead of a starter kit, so there is less code to explain.
- 25 to 27 December 2026: Claude wrote the code for the design, the three languages, the property board, photos, buyer matching, Telegram messages, the Today page, the menu, the four areas and the logo. We copied each part, ran it, tested it and committed it.
- 28 December 2026: Claude wrote the new login page design. Rezdar said no to the first design and sent a picture of the style we wanted.
- 29 December 2026: Claude wrote the language choice in the office form for a new buyer, with a test. We copied it, ran it and tested it.
- 29 December 2026: Claude wrote `PhotoCleaner.php`, which saves photos without their GPS place, with two tests. We copied it, ran it and tested it.
- 29 December 2026: Claude wrote the change that lets the online site use a secret demo password, with a test. We copied it, ran it and tested it.
- 29 December 2026: Claude wrote the fixes for code review 2, with a test. We copied them, ran them and tested them.
- 29 December 2026: Claude wrote "More in this area" on the property page and the numbers on the Today page, with two tests. We chose these two from a list of ideas from Claude.
- 29 December 2026: Rezdar had the idea to add "Near a mosque" to the features of a property. Claude wrote the code (`FeatureSeeder.php`).
- 29 December 2026: Rezdar saw that "Wide street" does not say how many meters. Claude added the street width to a property: a migration, a form box, a rule and a test.
- 29 December 2026: Rezdar did not like the login page and sent a picture of a style with diamond photos. Claude wrote the new page (`diamond-photos.blade.php`). Rezdar chose the light blue color and the picture of the house.
- 29 December 2026: Rezdar asked for an About us page and told Claude what to say about the office. Claude corrected the English, added the part "How we help you", translated it and wrote the page, with a test.
- 29 December 2026: Rezdar gave the place of the office (opposite Italian Village 1) and the Google Maps link. Claude added them to the contact page and the footer.
- 30 December 2026: Rezdar said the real name of the office is DASTMAYA. Claude changed the name on the pages, the logo, the Telegram messages and the README. Then we copied the database to the new name `dastmaya` and renamed the project folder, with steps from Claude. Some names inside the code, like `config/dastpak.php`, are still the old ones.
- Claude helped us write this log and the README.

## What we wrote or changed by hand

- 27 December 2026, Balla: made the logo smaller on cards without a photo, in `property-photo.blade.php`. Claude gave the line.
- 27 December 2026, Rezdar: added a "Log out" button for customers, in `dashboard.blade.php`. Claude gave the code.
- 28 December 2026, Rezdar: gave the login and the buyer form separate try counters, in `routes/web.php`. Claude gave the two lines.
- 28 December 2026, Rezdar: made the phone box accept only numbers, in two form files and two language files. Claude gave the lines.

## ERD critique

Claude drew the plan of the database from our description of the office. On 29 December 2026 Claude compared the diagram in the README with the real tables and found 3 points. We agreed with what Claude recommended for each one.

1. The diagram forgot the `description` of a property. Accepted, and we added it to the diagram.
2. When a property is sold, we do not save the date or who bought it. Rejected for now, because the office can already see which properties are sold, and there is little time before the deadline.
3. The same owner can be added twice with the same phone number. Rejected for now, because the office can look in the list of owners first.

## Code review 1

Claude reviewed the code on 27 December 2026 and found 6 problems.

1. A customer account had no "Log out" button. Accepted, because when customers finish using their accounts, they can log out to prevent other people from accessing their accounts. Example: a customer logs in on a computer at a university. If they leave without logging out, another person might access their account.
2. The login and the buyer form shared one counter for too many tries, so 5 forms from the office Wi-Fi could block the login for up to a minute. Accepted, because now 5 buyers can send the form from the same Wi-Fi, and I can still log in normally and see their requests.
3. The phone box accepted any word, like "hello". We first wanted to reject this, then accepted it, because a phone must be numbers, not text.
4. When the office added a buyer, the site saved the language of the office page, so an Arabic buyer could get Telegram messages in Kurdish. Accepted, because the buyer may not understand Kurdish or English. Now the office chooses the language of the buyer.
5. Phones write the GPS place inside a photo, so a visitor could download a photo and find the address that only the office should see. Accepted, because the house of the owner must stay private and safe, and buyers must not skip the office and go to the owner.
6. The README shows the admin email and password, so if the site goes online, anyone could log in as admin. Accepted, because it is dangerous: a stranger could change or archive our properties and see the phone numbers of all owners and buyers. Claude explained this danger to us first. Now a secret line in `.env` changes the password.

## Code review 2

Claude reviewed the code again on 29 December 2026 and found 5 problems. Claude explained each one and recommended to accept all of them, and we agreed.

1. If Telegram did not answer, saving a property waited 10 seconds for each buyer. Accepted, because the office could think the site is broken and save the property twice. Now it waits 3 seconds.
2. The form promises photos up to 4 MB, but PHP can stop at 2 MB. Accepted, because many phone photos are bigger than 2 MB. On Rezdar's computer the limit was already 2 GB, so we changed nothing there. We wrote the step in the README for other computers.
3. The admin could not delete an account. Accepted, because an agent who leaves the office could still see the phone numbers of owners and buyers. Now the admin has a "Delete" button, and the properties of the agent go to the admin.
4. The Today page asked the database again for the area of every property (the N+1 problem). Accepted, because the page gets slower with more properties. Now it loads the areas together.
5. Four packages had security warnings. Accepted, because an update removes the warnings and all tests still pass.

## Times AI was wrong

1. Claude made up the areas of the office (Ankawa, Gulan and Kasnazan). Rezdar saw this and gave the four real areas: 32 Park, Turaq, Baxumnara and Bakhtyari.
2. Claude wrote the Arabic name of Turaq wrong (توراق). Rezdar corrected it to تورق.
3. Claude forgot to translate the label "Price in $", so it stayed in English on the Kurdish page. Claude found it in our screenshot, and we fixed it.
4. The new logo was too wide in the "No photo yet" box. Claude found it in our screenshot, and Balla fixed the line by hand.