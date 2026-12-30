<?php
// PHP validation. Each function returns "" when everything is correct.

function validMemberId($member_id) {
    return preg_match('/^[A-Za-z0-9\-]{3,20}$/D', $member_id) === 1;
}

function validateSignup($fullname, $member_id, $email, $password, $confirm) {
    if ($fullname === "" || $member_id === "" || $email === "" || $password === "") {
        return "All fields are required.";
    }
    if (mb_strlen($fullname) > 80) {
        return "Full name can be at most 80 characters.";
    }
    if (!validMemberId($member_id)) {
        return "Member ID must be 3 to 20 letters, numbers or hyphens.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {
        return "Please enter a valid email address.";
    }
    if (strlen($password) < 8 || strlen($password) > 72) {
        return "Password must be 8 to 72 characters.";
    }
    if ($password !== $confirm) {
        return "Passwords do not match.";
    }
    return "";
}

function validateApplication($title, $book_code) {
    if ($title === "" || $book_code === "") {
        return "Book title and book code are required.";
    }
    if (mb_strlen($title) > 150) {
        return "Book title can be at most 150 characters.";
    }
    if (mb_strlen($book_code) > 30) {
        return "Book code can be at most 30 characters.";
    }
    return "";
}

function validateToken($token) {
    if (!preg_match('/^TKN-[0-9]{4}$/D', $token)) {
        return "Token must look like TKN-0000.";
    }
    return "";
}

function validDate($date) {
    $check = DateTime::createFromFormat("Y-m-d", $date);
    return $check && $check->format("Y-m-d") === $date;
}
?>
