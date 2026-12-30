<?php
// PHP validation for the Book Catalogue search.
// Used by View/catalogueBooks.php and Controller/catalogueSearch.php.
function validateSearch($source) {
    $searchText = textInput($source, "searchBox");
    $category = strtolower(textInput($source, "categoryFilter"));
    $errors = [];

    if ($searchText !== "") {
        if (mb_strlen($searchText) < 2) {
            $errors["searchBox"] = "Please enter at least 2 characters.";
        } elseif (mb_strlen($searchText) > 100) {
            $errors["searchBox"] = "Search text cannot be longer than 100 characters.";
        } elseif (strpbrk($searchText, "<>@#$%^*=+{}[]|~`") !== false) {
            $errors["searchBox"] = "Symbols like < > @ # $ are not allowed.";
        }
    }
    // An empty category means "All".
    if ($category !== "" && !in_array($category,
        ["all", "science", "technology", "fiction", "history"], true)) {
        $errors["categoryFilter"] = "Choose one of: All, Science, Technology, Fiction, History.";
    }

    return [
        "searchBox" => $searchText,
        "categoryFilter" => $category,
        "availableOnly" => textInput($source, "availableOnly") === "1",
        "errors" => $errors
    ];
}
