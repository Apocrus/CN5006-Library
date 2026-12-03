<?php
/**
 * shared dashboard controller preparing authenticated user data and role-specific menu items
 */
require_once __DIR__ . '/classes/Auth.php';
require_once __DIR__ . '/config/Database.php';

Auth::requireLogin();

$username = $_SESSION['username'] ?? '';
$roleId = (int)($_SESSION['role_id'] ?? 0);
$isMember = ($roleId === Database::roleMemID);
$isLibrarian = ($roleId === Database::roleLibID);
$roleLabel = $isLibrarian ? 'Βιβλιοθηκονόμος' : 'Μέλος';

$menuItems = [];
if ($isMember) {
    $menuItems = [
        ['label' => 'Κατάλογος Βιβλίων', 'href' => 'member/catalog.php'],
        ['label' => 'Οι Κρατήσεις μου', 'href' => 'member/my_reservations.php'],
    ];
} elseif ($isLibrarian) {
    $menuItems = [
        ['label' => 'Διαχείριση Βιβλίων', 'href' => 'librarian/manage_books.php'],
        ['label' => 'Διαχείριση Δανεισμών', 'href' => 'librarian/manage_loans.php'],
    ];
}

$pageTitle = 'Πίνακας Ελέγχου - Δημοτική Βιβλιοθήκη';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<!-- TODO: add dashboard HTML/CSS layout using $username, $roleLabel, $isMember, $isLibrarian, and $menuItems -->


<!-- For user 
So I don't know how to go ahead with this, I'm gonna let you make it user based so I'll just build them
up and let you figure it out.

ISSUES I CAN'T SOLVE
1 Left and right button on books
Pretty self explanatory, if you have more than 4 books, you should be able to go left and right to see
your other books

2 LOANS and MY RESERVATIONS not working
I don't understand why but even though I copypasted the same exact code for the other two it's only
working for the first tab.

3 BOOKS REMOVED AND ADDED
I think having the option to 'remove a loan/book/reservation' 'add a loan/book/reservation' would be
good, but idk how to make it so it adds and removes the book. And I don't think we want to make a
whole ass new site just for that. I think what could work would be having the button and a textbox
next to it and let the user write the book they want to remove.

-->
<!--
<section>
<button type="button" class="collapse"> <h1 class="dashtext"> MY BOOKS </h1> </button>
    <div class="text">
            <div class="book-row">
            <a href="#" class="book-card">
                <img src="pictures/book_placeholder.png" alt="book cover" class="book-cover">
                <span class="book-title">μπουκ ταϊτλ</span>
            </a>
            <a href="#" class="book-card">
                <img src="pictures/book_placeholder.png" alt="book cover" class="book-cover">
                <span class="book-title">μπουκ ταϊτλ</span>
            </a>
            <a href="#" class="book-card">
                <img src="pictures/book_placeholder.png" alt="book cover" class="book-cover">
                <span class="book-title">μπουκ ταϊτλ</span>
            </a>
            <a href="#" class="book-card">
                <img src="pictures/book_placeholder.png" alt="book cover" class="book-cover">
                <span class="book-title">μπουκ ταϊτλ</span>
            </a>
        </div>
    </div>
<script>
    let btn = document.getElementsByClassName("collapse");
        btn[0].addEventListener("click", function () {
            this.classList.toggle("active");
            let content = this.nextElementSibling;
            if (content.style.display === "block") {
                content.style.display = "none";
            } else {
                content.style.display = "block";
            }
        });
    </script>
</section>

<section>
<button type="button" class="collapse"> <h1 class="dashtext"> MY LOANS </h1> </button>
    <div class="text">
            <div class="book-row">
            <a href="#" class="book-card">
                <img src="pictures/book_placeholder.png" alt="book cover" class="book-cover">
                <span class="book-title">μπουκ ταϊτλ</span>
            </a>
            <a href="#" class="book-card">
                <img src="pictures/book_placeholder.png" alt="book cover" class="book-cover">
                <span class="book-title">μπουκ ταϊτλ</span>
            </a>
            <a href="#" class="book-card">
                <img src="pictures/book_placeholder.png" alt="book cover" class="book-cover">
                <span class="book-title">μπουκ ταϊτλ</span>
            </a>
            <a href="#" class="book-card">
                <img src="pictures/book_placeholder.png" alt="book cover" class="book-cover">
                <span class="book-title">μπουκ ταϊτλ</span>
            </a>
        </div>
    </div>
<script>
    let btn = document.getElementsByClassName("collapse");
        btn[0].addEventListener("click", function () {
            this.classList.toggle("active");
            let content = this.nextElementSibling;
            if (content.style.display === "block") {
                content.style.display = "none";
            } else {
                content.style.display = "block";
            }
        });
    </script>
</section>

<section>
<button type="button" class="collapse"> <h1 class="dashtext"> MY RESERVATIONS </h1> </button>
    <div class="text">
            <div class="book-row">
            <a href="#" class="book-card">
                <img src="pictures/book_placeholder.png" alt="book cover" class="book-cover">
                <span class="book-title">μπουκ ταϊτλ</span>
            </a>
            <a href="#" class="book-card">
                <img src="pictures/book_placeholder.png" alt="book cover" class="book-cover">
                <span class="book-title">μπουκ ταϊτλ</span>
            </a>
            <a href="#" class="book-card">
                <img src="pictures/book_placeholder.png" alt="book cover" class="book-cover">
                <span class="book-title">μπουκ ταϊτλ</span>
            </a>
            <a href="#" class="book-card">
                <img src="pictures/book_placeholder.png" alt="book cover" class="book-cover">
                <span class="book-title">μπουκ ταϊτλ</span>
            </a>
        </div>
    </div>
<script>
    let btn = document.getElementsByClassName("collapse");
        btn[0].addEventListener("click", function () {
            this.classList.toggle("active");
            let content = this.nextElementSibling;
            if (content.style.display === "block") {
                content.style.display = "none";
            } else {
                content.style.display = "block";
            }
        });
    </script>
</section>
-->

<!-- For Admin -->
<body class = "dashboard-bg-color"> </body>

<div>
<button class="admin-option"> Add book </button>
<input class="searchbar2" type="text" placeholder="Search.."> <!-- Meant to be a 'upload PDF' button -->
<!-- Automatically when a book is added should have a 'booknumber' aka its ID number as the title -->
</div>

<div>
<button class="admin-option"> Remove book </button>
<input class="searchbar2" type="text" placeholder="Search.."> <!-- Add book title, have it removed -->
</div>

<div>
<button class="admin-option"> Edit book title </button>
<input class="searchbar2" type="text" placeholder="Search.."> <!-- Have book name who you want to change -->
<input class="searchbar2" type="text" placeholder="Search.."> <!-- Book's new name -->
</div>

<div>
<button class="admin-option"> Edit book cover </button>
<input class="searchbar2" type="text" placeholder="Search.."> <!-- Meant to be a 'upload PDF file' button -->
</div>

<div>
<button class="admin-option"> Edit book information </button>
<input class="searchbar2" type="text" placeholder="Search.."> <!-- Book you want to heavily edit-->

<!-- after pressing this button the rest of these options should appear -->
</div>

<div>
<button class="admin-option"> Book title </button>
<input class="searchbar2" type="text" placeholder="Search.."> <!-- If possible make it so it's not that
much above the book title choice, make it like right under it, same for the rest here -->
<button class="admin-option"> Author name </button>
<input class="searchbar2" type="text" placeholder="Search..">
<button class="admin-option"> Release date </button>
<input class="searchbar2" type="text" placeholder="Search..">
</div>
<div>
<button class="admin-option"> Page count </button>
<input class="searchbar2" type="text" placeholder="Search..">
<button class="admin-option"> Book genre </button>
<input class="searchbar2" type="text" placeholder="Search..">
<button class="admin-option"> Book description </button>
<input class="searchbar2" type="text" placeholder="Search..">
</div>


<?php require_once __DIR__ . '/includes/footer.php'; ?>