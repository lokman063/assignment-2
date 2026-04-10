<?php
$users = [
" rAHim@gmail.com ", 
" kArim@outlook.com ", 
" sUmi@yahoo.com ",
" rafiq@yahoo.com ",
" lokman@yahoo.com ",
" belal@yahoo.com ",
" iQbal@gmail.com ",
" sarWar@gmail.com "
];

foreach ($users as $user) {
    

    // 1. Convert to lowercase first (to normalize)
    $user = strtolower($user);

    // 2. Split email into name and domain
    list($name, $domain) = explode("@", $user);

    // 3. Convert name to Title Case
    $name = ucwords($name);

    // 4. Print formatted output
    echo "Name: $name, Domain: $domain <br>"  ;
}
