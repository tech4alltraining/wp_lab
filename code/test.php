<?php
// Runs every sample program on PHP's built-in server and checks its answers.
// Usage: php code/test.php      Exit code 1 means something failed.
//
// The MySQL programs are tested only when these are set:
//   WPLAB_DB_HOST, WPLAB_DB_PORT, WPLAB_DB_USER, WPLAB_DB_PASSWORD
// Use an empty test server. The test creates the databases practice, bank and
// college, removes them afterwards, and stops if one of them already exists.

$failed = 0;
$passed = 0;

function check(string $label, bool $ok): void
{
    global $failed, $passed;
    $ok ? $passed++ : $failed++;
    if (!$ok) {
        echo "FAIL  $label\n";
    }
}

// Every .php file must parse.
$files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(__DIR__, FilesystemIterator::SKIP_DOTS));
foreach ($files as $file) {
    if ($file->getExtension() === "php") {
        exec(escapeshellarg(PHP_BINARY) . " -l " . escapeshellarg($file) . " 2>&1", $out, $code);
        check("syntax of $file", $code === 0);
    }
}

// Work on a copy, so that saved users never end up in the repository.
$root = sys_get_temp_dir() . "/wp-lab-" . getmypid();
exec("cp -R " . escapeshellarg(__DIR__) . " " . escapeshellarg($root));
@unlink("$root/exp15/data/users.txt");

$dbHost = getenv("WPLAB_DB_HOST");
$dbPort = (int) (getenv("WPLAB_DB_PORT") ?: 3306);
$databases = ["practice", "bank", "college"];
$db = null;

if ($dbHost) {
    $login = ["host" => $dbHost, "user" => getenv("WPLAB_DB_USER"), "password" => getenv("WPLAB_DB_PASSWORD")];
    file_put_contents("$root/config.php", "<?php\nreturn " . var_export($login, true) . ";\n");

    $db = mysqli_connect($dbHost, $login["user"], $login["password"], "", $dbPort);
    foreach ($databases as $name) {
        if (mysqli_num_rows(mysqli_query($db, "SHOW DATABASES LIKE '$name'")) > 0) {
            exec("rm -rf " . escapeshellarg($root));
            echo "Stopped: the database '$name' already exists on this server.\n";
            exit(1);
        }
    }
    foreach (["demos/practice.sql", "exp17/schema.sql", "exp18/schema.sql"] as $script) {
        mysqli_multi_query($db, file_get_contents("$root/$script"));
        while (mysqli_next_result($db)) {
        }
    }
}

$port = 8000 + getmypid() % 1000;
$server = proc_open(
    [PHP_BINARY, "-d", "display_errors=1", "-d", "error_reporting=-1", "-d", "mysqli.default_port=$dbPort", "-S", "127.0.0.1:$port", "-t", $root],
    [1 => ["file", "/dev/null", "w"], 2 => ["file", "$root/server.log", "w"]],
    $pipes
);
for ($i = 0; $i < 50 && !@fsockopen("127.0.0.1", $port); $i++) {
    usleep(100000);
}

$browser = null;
function newBrowser(): void
{
    global $browser;
    $browser = curl_init();
    curl_setopt_array($browser, [CURLOPT_RETURNTRANSFER => true, CURLOPT_FOLLOWLOCATION => true, CURLOPT_COOKIEFILE => ""]);
}

function visit(string $page, ?array $post = null): string
{
    global $browser, $port;
    curl_setopt($browser, CURLOPT_URL, "http://127.0.0.1:$port/$page");
    if ($post === null) {
        curl_setopt($browser, CURLOPT_HTTPGET, true);
    } else {
        curl_setopt($browser, CURLOPT_POST, true);
        curl_setopt($browser, CURLOPT_POSTFIELDS, http_build_query($post));
    }
    $html = curl_exec($browser);
    check("$page answers 200", curl_getinfo($browser, CURLINFO_RESPONSE_CODE) === 200);
    check("$page has no PHP warning", !preg_match("/<b>(Warning|Notice|Deprecated|Fatal error|Parse error)<\/b>/", $html));
    return $html;
}

function expect(string $page, ?array $post, string $wanted): void
{
    check("$page " . json_encode($post) . " shows '$wanted'", str_contains(visit($page, $post), $wanted));
}

newBrowser();

// Demos
expect("demos/hello.php", null, "This page was built at");
expect("demos/marks.php", null, "Anu scored 72: Pass");
expect("demos/greeting.php?full_name=Anu", null, "Hello, Anu");
expect("demos/greeting.php?full_name=%3Cb%3EAnu", null, "Hello, &lt;b&gt;Anu");
expect("demos/get-post.php?city=Kannur", null, "[city] =&gt; Kannur");
expect("demos/get-post.php", ["city" => "Kannur"], "Method: POST");
expect("demos/check-number.php", null, '"12abc"');
expect("demos/table.php", null, "7 x 10 = 70");
expect("demos/switch.php?day=sun", null, "Holiday");
expect("demos/switch.php?day=mon", null, "Working day");
expect("demos/array-basics.php", null, "Divya is 18");
expect("demos/rows.php", null, "Learning SQL");
expect("demos/dropdown.php?city=Kannur", null, "You chose Kannur");
expect("demos/dropdown.php?city=Paris", null, "not in the list");
expect("demos/total.php", null, "Total with a loop: 73");
expect("demos/first-cookie.php", null, "First visit");
expect("demos/first-cookie.php", null, "Welcome back");
expect("demos/session-start.php", null, "You arrived at");
expect("demos/profile-form.php", ["name" => "", "city" => ""], "Fill in both boxes");
expect("demos/profile-form.php", ["name" => "Anu", "city" => "Kannur"], "City: Kannur");
expect("demos/visit-log.php", null, "Visits so far: 1");
expect("demos/visit-log.php", null, "Visits so far: 2");
expect("demos/missing-file.php", null, "does not exist yet");
expect("demos/csv-line.php", null, "Name read back: Anu, K");

expect("demos/digits.php", null, "Last digit: 7. Rest: 24.");
expect("demos/slabs.php", null, "300 units: slab 4");
expect("demos/boundary.php", null, "25.5: Hot");
expect("demos/discount.php", null, "One after the other: 90");
expect("demos/first-item.php", null, "Second test: found at 0");
expect("demos/row-by-key.php", null, "B12 costs 320");
expect("demos/ties.php", null, "array_keys: Tue, Thu");
expect("demos/no-redirect.php", ["buy" => "1"], "Orders placed: 1");
expect("demos/no-redirect.php", ["buy" => "1"], "Orders placed: 2");
expect("demos/short-cookie.php", null, "No cookie");
expect("demos/short-cookie.php", null, "still here");
expect("demos/bytes.php", null, "strlen: 21, mb_strlen: 7");

// Experiments 1 to 5
expect("exp01/calculator.php?num1=7&num2=2&op=add", null, "Result: 9");
expect("exp01/calculator.php?num1=7&num2=2&op=sub", null, "Result: 5");
expect("exp01/calculator.php?num1=7&num2=2&op=mul", null, "Result: 14");
expect("exp01/calculator.php?num1=7&num2=2&op=div", null, "Result: 3.5");
expect("exp01/calculator.php?num1=0&num2=0&op=add", null, "Result: 0");
expect("exp01/calculator.php?num1=7&num2=0&op=div", null, "Cannot divide by zero");
expect("exp01/calculator.php?num1=7&num2=0.0&op=div", null, "Cannot divide by zero");
expect("exp01/calculator.php?num1=&num2=2&op=add", null, "Enter both numbers");
expect("exp01/calculator.php?num1=abc&num2=2&op=add", null, "Only numbers");
expect("exp01/calculator.php?num1=1&num2=2&op=pow", null, "Unknown operation");
expect("exp02/armstrong.php", ["num" => "153"], "153 is an Armstrong number");
expect("exp02/armstrong.php", ["num" => "371"], "371 is an Armstrong number");
expect("exp02/armstrong.php", ["num" => "123"], "Sum of cubes is 36. 123 is not");
expect("exp02/armstrong.php", ["num" => "100"], "100 is not");
expect("exp02/armstrong.php", ["num" => "12.5"], "Enter a three-digit");
expect("exp02/armstrong.php", ["num" => "1634"], "Enter a three-digit");
foreach (["0" => "0.00", "50" => "175.00", "51" => "179.00", "150" => "575.00", "250" => "1,095.00", "300" => "1,420.00"] as $units => $bill) {
    expect("exp03/bill.php", ["units" => $units], "₹$bill<");
}
expect("exp03/bill.php", ["units" => "-5"], "0 or more");
foreach (["9" => "Cold", "10" => "Normal", "25" => "Normal", "25.5" => "Hot", "41" => "Heatwave", "61" => "Check input", "" => "as a number"] as $temp => $text) {
    expect("exp04/temperature.php", ["temp" => $temp], $text);
}
expect("exp05/ticket.php", ["age" => "10", "hour" => "14"], "₹90.00. Child fare. Matinee");
expect("exp05/ticket.php", ["age" => "65", "hour" => "18"], "₹140.00. Senior fare.");
expect("exp05/ticket.php", ["age" => "30", "hour" => "17"], "₹200.00. Full fare.");
expect("exp05/ticket.php", ["age" => "30", "hour" => "24"], "hour 0 to 23");

// Experiments 6 to 10
expect("exp06/grocery.php", null, "Most expensive: Tea (₹150)");
expect("exp06/grocery.php", null, "₹395");
expect("exp07/search.php?name=DIVYA", null, "Found at index 3");
expect("exp07/search.php?name=Hari", null, "<li>Hari</li>");
expect("exp08/result.php?roll=101", null, "Computer Engineering");
expect("exp08/result.php?roll=999", null, "No student has that roll number");
expect("exp09/sales.php", null, "Total: ₹202,300");
expect("exp09/sales.php", null, "Average: ₹16,858.33");
expect("exp09/sales.php", null, "₹25,000 in Jul");
expect("exp09/sales.php", null, "₹9,800 in Mar");
expect("exp10/inventory.php", ["product" => "Rice", "quantity" => "4"], "<td>Rice</td><td>6</td>");
expect("exp10/inventory.php", ["product" => "Tea", "quantity" => "3"], "Out of stock: Tea");
expect("exp10/inventory.php", ["product" => "Tea", "quantity" => "4"], "Insufficient stock. Only 3 left");
expect("exp10/inventory.php", ["product" => "Soap", "quantity" => "1"], "not in the shop");
expect("exp10/inventory.php", ["product" => "Tea", "quantity" => "1.5"], "whole number");

// Experiments 11 to 14
expect("exp11/counter.php", null, "page 1 time");
expect("exp11/counter.php", null, "page 2 time");
expect("exp11/counter.php", ["reset" => "1"], "page 1 time");
expect("exp12/theme.php", null, "background-color: white");
expect("exp12/theme.php", ["theme" => "blue"], "background-color: #cfe2ff");
expect("exp12/theme.php", ["theme" => "pink"], "background-color: #cfe2ff");
expect("exp12/theme.php", ["theme" => "reset"], "background-color: white");
expect("exp13/tax.php", null, "No country chosen yet");
expect("exp13/tax.php", ["country" => "UK"], "Tax rate for UK: 20%");
expect("exp14/language.php", ["language" => "Malayalam"], "<h1>സ്വാഗതം!</h1>");
newBrowser();
expect("exp13/tax.php", null, "No country chosen yet");

// Experiments 15 and 16
expect("exp15/view_users.php", null, "No users saved yet");
expect("exp15/save_user.php", ["name" => "", "email" => "a@example.com", "age" => "19"], "Enter a name");
expect("exp15/save_user.php", ["name" => "Anu", "email" => "anu", "age" => "19"], "valid email");
expect("exp15/save_user.php", ["name" => "Anu", "email" => "a@example.com", "age" => "0"], "age from 1 to 120");
expect("exp15/save_user.php", ["name" => 'Anu "A", K', "email" => "anu@example.com", "age" => "19"], "Data Saved Successfully");
expect("exp15/view_users.php", null, "Anu &quot;A&quot;, K");
expect("exp16/count.php", null, "<th>Words</th><td>12</td>");
expect("exp16/count.php", null, "<th>Lines</th><td>3</td>");

// Module 6, Experiments 17 and 18
if ($db) {
    expect("demos/books.php", null, "Number of books: 3");
    expect("demos/book-search.php?title=PHP+Basics", null, "PHP Basics costs ₹250");
    expect("demos/book-search.php?title=" . urlencode("x' OR '1'='1"), null, "No book has that title");

    $account = ["account_no" => "101", "customer_name" => "Anu D'Souza", "account_type" => "Savings", "balance" => "1500.75"];
    expect("exp17/accounts_list.php", null, "No accounts yet");
    expect("exp17/create_account.php", $account, "Account Created Successfully");
    expect("exp17/accounts_list.php", null, "<td>Anu D&#039;Souza</td>");
    expect("exp17/accounts_list.php", null, "<td>1,500.75</td>");
    expect("exp17/create_account.php", $account, "Account number 101 already exists");
    expect("exp17/create_account.php", ["account_no" => "abc"] + $account, "account number from 1");
    expect("exp17/create_account.php", ["account_no" => "102", "customer_name" => ""] + $account, "Enter a name");
    expect("exp17/create_account.php", ["account_no" => "102", "account_type" => "Gold"] + $account, "Choose Savings or Current");
    expect("exp17/create_account.php", ["account_no" => "102", "balance" => "-5"] + $account, "Enter a balance");
    expect("exp17/create_account.php", ["account_no" => "102", "customer_name" => "<b>Eve", "balance" => "0"] + $account, "&lt;b&gt;Eve");

    $student = ["roll_no" => "104", "name" => "Fathima", "course" => "Computer Engineering", "marks" => "91"];
    expect("exp18/students_list.php", null, "<td>Divya</td>");
    expect("exp18/add_student.php", $student, "Record Added Successfully");
    expect("exp18/add_student.php", $student, "Roll number 104 already exists");
    expect("exp18/add_student.php", ["roll_no" => "105", "marks" => "101"] + $student, "marks from 0 to 100");
    expect("exp18/edit_student.php?roll_no=103", null, 'value="Cyber Forensics"');
    expect("exp18/edit_student.php?roll_no=999", null, "No student has that roll number");
    expect("exp18/edit_student.php?roll_no=" . urlencode("103 OR 1=1"), null, "No student has that roll number");
    expect("exp18/edit_student.php?roll_no=103", ["name" => "", "course" => "X", "marks" => "5"], "Enter a name and a course");
    expect("exp18/edit_student.php?roll_no=103", ["name" => "Divya", "course" => "Cyber Forensics", "marks" => "48"], "Record Updated Successfully");
    expect("exp18/students_list.php", null, "<td>48</td>");
    expect("exp18/delete_student.php", null, "<h1>Students</h1>");
    visit("exp18/delete_student.php", ["roll_no" => "101 OR 1=1"]);
    check("an injected delete removes nothing", mysqli_num_rows(mysqli_query($db, "SELECT * FROM college.students")) === 4);
    expect("exp18/delete_student.php", ["roll_no" => "102"], "Record Deleted Successfully");
    check("delete removes one row", mysqli_num_rows(mysqli_query($db, "SELECT * FROM college.students")) === 3);

    foreach ($databases as $name) {
        mysqli_query($db, "DROP DATABASE $name");
    }
} else {
    echo "MySQL programs were not run: WPLAB_DB_HOST is not set.\n";
}

proc_terminate($server);
exec("rm -rf " . escapeshellarg($root));

echo "$passed checks passed, $failed failed\n";
exit($failed > 0 ? 1 : 0);
