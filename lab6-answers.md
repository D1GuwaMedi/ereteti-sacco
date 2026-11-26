# Lab 6 — my answers

Admission number: 226552
1. In process-delivery.php, the browser already checks the member number.
   Why does PHP check it again? Name one way the browser's check can be skipped.

PHP checks the member number again because the browser check runs on the user's side and cannot be trusted to protect the database, which is why `process-delivery.php` had to catch duplicates like `ER-0001` or unknown members like `ER-0099`. Anyone can skip the browser check by sending a POST request straight to `process-delivery.php` using a tool like Postman or cURL.

2. In my INSERT, bind_param has the letters 'issd'. What does each letter
   stand for, and which value does it go with?

The letters in `'issd'` stand for integer (`i`), string (`s`), string (`s`), and double/decimal (`d`). In order, `i` goes with the farmer's ID (`$farmer_id`), the first `s` goes with the delivery date (`$delivery_date`), the second `s` goes with the delivery session (`$session`), and `d` goes with the milk volume in litres (`$litres`).

3. Why is Delete a small form sent by post, while Edit is a link?

Delete is a small POST form because deleting actually changes the database, so it should never happen through a link that could be cached, bookmarked, or triggered accidentally—which is why Delete works as a button. Edit is a link (GET request) because clicking it only opens the edit page to load the form without changing anything yet.

4. Someone opens deliveries.php?date=' OR '1'='1 on my site.
   What happens, and why does my prepared statement not run it as SQL?

When I typed `' OR '1'='1` into the address bar on `deliveries.php`, the page simply showed 0 deliveries instead of exposing all records. My prepared statement did not run it as SQL because the SQL query structure is compiled first, and the input value is sent separately as literal data, so the database just looked for a date matching that exact text.