<?php

/**
 * Builds database/quizmaster.sqlite for Vercel demo deploys.
 * Run: php scripts/build-sqlite.php
 */

declare(strict_types=1);

$root = dirname(__DIR__);
$target = $root . '/database/quizmaster.sqlite';

if (is_file($target)) {
    unlink($target);
}

$pdo = new PDO('sqlite:' . $target, null, null, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

$pdo->exec('PRAGMA foreign_keys = ON');

$pdo->exec(<<<'SQL'
CREATE TABLE users (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  name TEXT NOT NULL,
  email TEXT NOT NULL UNIQUE,
  password TEXT NOT NULL,
  role TEXT NOT NULL DEFAULT 'user' CHECK(role IN ('user', 'admin')),
  created_at TEXT NOT NULL DEFAULT (datetime('now'))
);

CREATE TABLE categories (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  name TEXT NOT NULL UNIQUE,
  slug TEXT NOT NULL UNIQUE,
  description TEXT NOT NULL DEFAULT '',
  icon TEXT NOT NULL DEFAULT 'book'
);

CREATE TABLE quizzes (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  category_id INTEGER NOT NULL,
  title TEXT NOT NULL,
  description TEXT NOT NULL,
  time_limit INTEGER NOT NULL DEFAULT 300,
  is_published INTEGER NOT NULL DEFAULT 1,
  created_by INTEGER NULL,
  created_at TEXT NOT NULL DEFAULT (datetime('now')),
  updated_at TEXT NOT NULL DEFAULT (datetime('now')),
  FOREIGN KEY (category_id) REFERENCES categories(id),
  FOREIGN KEY (created_by) REFERENCES users(id)
);

CREATE TABLE questions (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  quiz_id INTEGER NOT NULL,
  question_text TEXT NOT NULL,
  points INTEGER NOT NULL DEFAULT 1,
  sort_order INTEGER NOT NULL DEFAULT 0,
  FOREIGN KEY (quiz_id) REFERENCES quizzes(id) ON DELETE CASCADE
);

CREATE TABLE options (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  question_id INTEGER NOT NULL,
  option_text TEXT NOT NULL,
  is_correct INTEGER NOT NULL DEFAULT 0,
  sort_order INTEGER NOT NULL DEFAULT 0,
  FOREIGN KEY (question_id) REFERENCES questions(id) ON DELETE CASCADE
);

CREATE TABLE attempts (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  user_id INTEGER NOT NULL,
  quiz_id INTEGER NOT NULL,
  score INTEGER NOT NULL DEFAULT 0,
  max_score INTEGER NOT NULL DEFAULT 0,
  percentage REAL NOT NULL DEFAULT 0,
  time_taken INTEGER NOT NULL DEFAULT 0,
  started_at TEXT NOT NULL,
  completed_at TEXT NOT NULL,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (quiz_id) REFERENCES quizzes(id) ON DELETE CASCADE
);

CREATE TABLE attempt_answers (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  attempt_id INTEGER NOT NULL,
  question_id INTEGER NOT NULL,
  option_id INTEGER NULL,
  is_correct INTEGER NOT NULL DEFAULT 0,
  FOREIGN KEY (attempt_id) REFERENCES attempts(id) ON DELETE CASCADE,
  FOREIGN KEY (question_id) REFERENCES questions(id) ON DELETE CASCADE,
  FOREIGN KEY (option_id) REFERENCES options(id) ON DELETE SET NULL
);

CREATE TABLE sessions (
  id TEXT PRIMARY KEY,
  data TEXT NOT NULL,
  expires_at INTEGER NOT NULL
);
SQL);

$adminHash = password_hash('admin123', PASSWORD_DEFAULT);
$studentHash = password_hash('student123', PASSWORD_DEFAULT);

$pdo->prepare('INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)')
    ->execute(['Site Admin', 'admin@quizmaster.com', $adminHash, 'admin']);
$pdo->prepare('INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)')
    ->execute(['Demo Student', 'student@quizmaster.com', $studentHash, 'user']);

$categories = [
    ['Education', 'education', 'Academic subjects and classroom knowledge', 'graduation'],
    ['General Knowledge', 'general-knowledge', 'Facts from around the world', 'globe'],
    ['Technology', 'technology', 'Computers, internet, and innovation', 'chip'],
    ['Entertainment', 'entertainment', 'Movies, music, and pop culture', 'film'],
];
$catStmt = $pdo->prepare('INSERT INTO categories (name, slug, description, icon) VALUES (?, ?, ?, ?)');
foreach ($categories as $c) {
    $catStmt->execute($c);
}

$quizzes = [
    [1, 'World History Basics', 'Test your knowledge of major historical events and civilizations.', 300],
    [1, 'Basic Mathematics', 'Arithmetic, percentages, and simple algebra for everyday skills.', 240],
    [2, 'World Capitals', 'Identify capital cities from around the globe.', 180],
    [2, 'Science Essentials', 'Physics, chemistry, and biology fundamentals.', 300],
    [3, 'Web Development 101', 'HTML, CSS, JavaScript, and how the web works.', 360],
    [3, 'Computer Fundamentals', 'Hardware, software, and operating systems.', 240],
    [4, 'Movie Classics', 'Iconic films and famous directors.', 240],
    [4, 'Music Legends', 'Artists, albums, and musical eras.', 180],
];
$quizStmt = $pdo->prepare(
    'INSERT INTO quizzes (category_id, title, description, time_limit, is_published, created_by) VALUES (?, ?, ?, ?, 1, 1)'
);
foreach ($quizzes as $q) {
    $quizStmt->execute($q);
}

$bank = [
    1 => [
        ['In which year did World War II end?', ['1945', '1918', '1939', '1960']],
        ['Who was the first President of the United States?', ['George Washington', 'Abraham Lincoln', 'Thomas Jefferson', 'John Adams']],
        ['The Great Wall is primarily associated with which country?', ['China', 'India', 'Japan', 'Mongolia']],
        ['Which ancient civilization built the pyramids of Giza?', ['Ancient Egyptians', 'Romans', 'Greeks', 'Mayans']],
        ['The Renaissance began in which country?', ['Italy', 'France', 'England', 'Spain']],
    ],
    2 => [
        ['What is 15% of 200?', ['30', '25', '35', '20']],
        ['Solve: 8 × 7 − 6', ['50', '56', '48', '62']],
        ['What is the square root of 81?', ['9', '8', '7', '18']],
        ['If a triangle has angles 40° and 60°, what is the third angle?', ['80°', '90°', '70°', '100°']],
        ['What is 3² + 4²?', ['25', '49', '12', '7']],
    ],
    3 => [
        ['What is the capital of Japan?', ['Tokyo', 'Osaka', 'Kyoto', 'Nagoya']],
        ['What is the capital of Australia?', ['Canberra', 'Sydney', 'Melbourne', 'Perth']],
        ['What is the capital of Canada?', ['Ottawa', 'Toronto', 'Vancouver', 'Montreal']],
        ['What is the capital of Brazil?', ['Brasília', 'Rio de Janeiro', 'São Paulo', 'Salvador']],
        ['What is the capital of Egypt?', ['Cairo', 'Alexandria', 'Giza', 'Luxor']],
    ],
    4 => [
        ['What is the chemical symbol for water?', ['H₂O', 'CO₂', 'O₂', 'NaCl']],
        ['Which planet is known as the Red Planet?', ['Mars', 'Venus', 'Jupiter', 'Mercury']],
        ['What gas do plants absorb from the atmosphere?', ['Carbon dioxide', 'Oxygen', 'Nitrogen', 'Hydrogen']],
        ['What is the powerhouse of the cell?', ['Mitochondria', 'Nucleus', 'Ribosome', 'Chloroplast']],
        ['At what Celsius temperature does water boil at sea level?', ['100°C', '90°C', '0°C', '50°C']],
    ],
    5 => [
        ['What does HTML stand for?', ['HyperText Markup Language', 'High Tech Modern Language', 'Hyper Transfer Markup Language', 'Home Tool Markup Language']],
        ['Which language is primarily used to style web pages?', ['CSS', 'Python', 'SQL', 'PHP']],
        ['Which symbol is used for IDs in CSS selectors?', ['#', '.', '*', '@']],
        ['What does HTTP stand for?', ['HyperText Transfer Protocol', 'High Transfer Text Protocol', 'Hyperlink Text Transfer Process', 'Host Transfer Text Protocol']],
        ['Which tag is used to create a hyperlink in HTML?', ['<a>', '<link>', '<href>', '<url>']],
    ],
    6 => [
        ['What does CPU stand for?', ['Central Processing Unit', 'Computer Personal Unit', 'Central Program Utility', 'Core Processing Utility']],
        ['Which storage type is typically fastest?', ['RAM', 'Hard Disk Drive', 'DVD', 'USB Flash Drive']],
        ['What is the main function of an operating system?', ['Manage hardware and software resources', 'Browse the internet only', 'Create documents', 'Play media files']],
        ['Which of these is an input device?', ['Keyboard', 'Monitor', 'Printer', 'Speaker']],
        ['Binary uses which two digits?', ['0 and 1', '1 and 2', 'A and B', 'True and False only as text']],
    ],
    7 => [
        ['Who directed the film Titanic (1997)?', ['James Cameron', 'Steven Spielberg', 'Christopher Nolan', 'Ridley Scott']],
        ['Which film features the quote “May the Force be with you”?', ['Star Wars', 'Star Trek', 'Avatar', 'The Matrix']],
        ['In The Lion King, what is Simba’s father’s name?', ['Mufasa', 'Scar', 'Rafiki', 'Timon']],
        ['Which animated film is about toys that come to life?', ['Toy Story', 'Finding Nemo', 'Frozen', 'Shrek']],
        ['Who played Jack Sparrow in Pirates of the Caribbean?', ['Johnny Depp', 'Orlando Bloom', 'Brad Pitt', 'Tom Cruise']],
    ],
    8 => [
        ['Which band performed “Bohemian Rhapsody”?', ['Queen', 'The Beatles', 'Pink Floyd', 'ABBA']],
        ['Who is known as the “King of Pop”?', ['Michael Jackson', 'Elvis Presley', 'Prince', 'Freddie Mercury']],
        ['Which instrument has 88 keys?', ['Piano', 'Violin', 'Flute', 'Harp']],
        ['The Beatles were originally from which city?', ['Liverpool', 'London', 'Manchester', 'New York']],
        ['How many strings does a standard guitar usually have?', ['6', '4', '5', '8']],
    ],
];

$qStmt = $pdo->prepare(
    'INSERT INTO questions (quiz_id, question_text, points, sort_order) VALUES (?, ?, 1, ?)'
);
$oStmt = $pdo->prepare(
    'INSERT INTO options (question_id, option_text, is_correct, sort_order) VALUES (?, ?, ?, ?)'
);

foreach ($bank as $quizId => $questions) {
    foreach ($questions as $index => [$text, $options]) {
        $qStmt->execute([$quizId, $text, $index + 1]);
        $questionId = (int) $pdo->lastInsertId();
        foreach ($options as $optIndex => $optText) {
            $oStmt->execute([$questionId, $optText, $optIndex === 0 ? 1 : 0, $optIndex + 1]);
        }
    }
}

echo "Created {$target}\n";
echo "Users: " . $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn() . "\n";
echo "Quizzes: " . $pdo->query('SELECT COUNT(*) FROM quizzes')->fetchColumn() . "\n";
echo "Questions: " . $pdo->query('SELECT COUNT(*) FROM questions')->fetchColumn() . "\n";
