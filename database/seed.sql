-- QuizMaster Seed Data
USE quizmaster;

INSERT INTO users (name, email, password, role) VALUES
('Site Admin', 'admin@quizmaster.com', '$2y$12$pGF2EmTDEydvXVLyAbZb8OL19EAlmZw.LbIfWHrdgUE56pi7YI1Ai', 'admin'),
('Demo Student', 'student@quizmaster.com', '$2y$12$TZCGUNIo0D.EF6z/M2wV/Ovvw1PIRwOIemSniFdyHkb2lQiUuSIjO', 'user');

INSERT INTO categories (name, slug, description, icon) VALUES
('Education', 'education', 'Academic subjects and classroom knowledge', 'graduation'),
('General Knowledge', 'general-knowledge', 'Facts from around the world', 'globe'),
('Technology', 'technology', 'Computers, internet, and innovation', 'chip'),
('Entertainment', 'entertainment', 'Movies, music, and pop culture', 'film');

-- Education quiz
INSERT INTO quizzes (category_id, title, description, time_limit, is_published, created_by) VALUES
(1, 'World History Basics', 'Test your knowledge of major historical events and civilizations.', 300, 1, 1),
(1, 'Basic Mathematics', 'Arithmetic, percentages, and simple algebra for everyday skills.', 240, 1, 1);

-- General Knowledge quiz
INSERT INTO quizzes (category_id, title, description, time_limit, is_published, created_by) VALUES
(2, 'World Capitals', 'Identify capital cities from around the globe.', 180, 1, 1),
(2, 'Science Essentials', 'Physics, chemistry, and biology fundamentals.', 300, 1, 1);

-- Technology quiz
INSERT INTO quizzes (category_id, title, description, time_limit, is_published, created_by) VALUES
(3, 'Web Development 101', 'HTML, CSS, JavaScript, and how the web works.', 360, 1, 1),
(3, 'Computer Fundamentals', 'Hardware, software, and operating systems.', 240, 1, 1);

-- Entertainment quiz
INSERT INTO quizzes (category_id, title, description, time_limit, is_published, created_by) VALUES
(4, 'Movie Classics', 'Iconic films and famous directors.', 240, 1, 1),
(4, 'Music Legends', 'Artists, albums, and musical eras.', 180, 1, 1);

-- Questions for World History Basics (quiz 1)
INSERT INTO questions (quiz_id, question_text, points, sort_order) VALUES
(1, 'In which year did World War II end?', 1, 1),
(1, 'Who was the first President of the United States?', 1, 2),
(1, 'The Great Wall is primarily associated with which country?', 1, 3),
(1, 'Which ancient civilization built the pyramids of Giza?', 1, 4),
(1, 'The Renaissance began in which country?', 1, 5);

INSERT INTO options (question_id, option_text, is_correct, sort_order) VALUES
(1, '1945', 1, 1), (1, '1918', 0, 2), (1, '1939', 0, 3), (1, '1960', 0, 4),
(2, 'George Washington', 1, 1), (2, 'Abraham Lincoln', 0, 2), (2, 'Thomas Jefferson', 0, 3), (2, 'John Adams', 0, 4),
(3, 'China', 1, 1), (3, 'India', 0, 2), (3, 'Japan', 0, 3), (3, 'Mongolia', 0, 4),
(4, 'Ancient Egyptians', 1, 1), (4, 'Romans', 0, 2), (4, 'Greeks', 0, 3), (4, 'Mayans', 0, 4),
(5, 'Italy', 1, 1), (5, 'France', 0, 2), (5, 'England', 0, 3), (5, 'Spain', 0, 4);

-- Basic Mathematics (quiz 2)
INSERT INTO questions (quiz_id, question_text, points, sort_order) VALUES
(2, 'What is 15% of 200?', 1, 1),
(2, 'Solve: 8 × 7 − 6', 1, 2),
(2, 'What is the square root of 81?', 1, 3),
(2, 'If a triangle has angles 40° and 60°, what is the third angle?', 1, 4),
(2, 'What is 3² + 4²?', 1, 5);

INSERT INTO options (question_id, option_text, is_correct, sort_order) VALUES
(6, '30', 1, 1), (6, '25', 0, 2), (6, '35', 0, 3), (6, '20', 0, 4),
(7, '50', 1, 1), (7, '56', 0, 2), (7, '48', 0, 3), (7, '62', 0, 4),
(8, '9', 1, 1), (8, '8', 0, 2), (8, '7', 0, 3), (8, '18', 0, 4),
(9, '80°', 1, 1), (9, '90°', 0, 2), (9, '70°', 0, 3), (9, '100°', 0, 4),
(10, '25', 1, 1), (10, '49', 0, 2), (10, '12', 0, 3), (10, '7', 0, 4);

-- World Capitals (quiz 3)
INSERT INTO questions (quiz_id, question_text, points, sort_order) VALUES
(3, 'What is the capital of Japan?', 1, 1),
(3, 'What is the capital of Australia?', 1, 2),
(3, 'What is the capital of Canada?', 1, 3),
(3, 'What is the capital of Brazil?', 1, 4),
(3, 'What is the capital of Egypt?', 1, 5);

INSERT INTO options (question_id, option_text, is_correct, sort_order) VALUES
(11, 'Tokyo', 1, 1), (11, 'Osaka', 0, 2), (11, 'Kyoto', 0, 3), (11, 'Nagoya', 0, 4),
(12, 'Canberra', 1, 1), (12, 'Sydney', 0, 2), (12, 'Melbourne', 0, 3), (12, 'Perth', 0, 4),
(13, 'Ottawa', 1, 1), (13, 'Toronto', 0, 2), (13, 'Vancouver', 0, 3), (13, 'Montreal', 0, 4),
(14, 'Brasília', 1, 1), (14, 'Rio de Janeiro', 0, 2), (14, 'São Paulo', 0, 3), (14, 'Salvador', 0, 4),
(15, 'Cairo', 1, 1), (15, 'Alexandria', 0, 2), (15, 'Giza', 0, 3), (15, 'Luxor', 0, 4);

-- Science Essentials (quiz 4)
INSERT INTO questions (quiz_id, question_text, points, sort_order) VALUES
(4, 'What is the chemical symbol for water?', 1, 1),
(4, 'Which planet is known as the Red Planet?', 1, 2),
(4, 'What gas do plants absorb from the atmosphere?', 1, 3),
(4, 'What is the powerhouse of the cell?', 1, 4),
(4, 'At what Celsius temperature does water boil at sea level?', 1, 5);

INSERT INTO options (question_id, option_text, is_correct, sort_order) VALUES
(16, 'H₂O', 1, 1), (16, 'CO₂', 0, 2), (16, 'O₂', 0, 3), (16, 'NaCl', 0, 4),
(17, 'Mars', 1, 1), (17, 'Venus', 0, 2), (17, 'Jupiter', 0, 3), (17, 'Mercury', 0, 4),
(18, 'Carbon dioxide', 1, 1), (18, 'Oxygen', 0, 2), (18, 'Nitrogen', 0, 3), (18, 'Hydrogen', 0, 4),
(19, 'Mitochondria', 1, 1), (19, 'Nucleus', 0, 2), (19, 'Ribosome', 0, 3), (19, 'Chloroplast', 0, 4),
(20, '100°C', 1, 1), (20, '90°C', 0, 2), (20, '0°C', 0, 3), (20, '50°C', 0, 4);

-- Web Development 101 (quiz 5)
INSERT INTO questions (quiz_id, question_text, points, sort_order) VALUES
(5, 'What does HTML stand for?', 1, 1),
(5, 'Which language is primarily used to style web pages?', 1, 2),
(5, 'Which symbol is used for IDs in CSS selectors?', 1, 3),
(5, 'What does HTTP stand for?', 1, 4),
(5, 'Which tag is used to create a hyperlink in HTML?', 1, 5);

INSERT INTO options (question_id, option_text, is_correct, sort_order) VALUES
(21, 'HyperText Markup Language', 1, 1), (21, 'High Tech Modern Language', 0, 2), (21, 'Hyper Transfer Markup Language', 0, 3), (21, 'Home Tool Markup Language', 0, 4),
(22, 'CSS', 1, 1), (22, 'Python', 0, 2), (22, 'SQL', 0, 3), (22, 'PHP', 0, 4),
(23, '#', 1, 1), (23, '.', 0, 2), (23, '*', 0, 3), (23, '@', 0, 4),
(24, 'HyperText Transfer Protocol', 1, 1), (24, 'High Transfer Text Protocol', 0, 2), (24, 'Hyperlink Text Transfer Process', 0, 3), (24, 'Host Transfer Text Protocol', 0, 4),
(25, '<a>', 1, 1), (25, '<link>', 0, 2), (25, '<href>', 0, 3), (25, '<url>', 0, 4);

-- Computer Fundamentals (quiz 6)
INSERT INTO questions (quiz_id, question_text, points, sort_order) VALUES
(6, 'What does CPU stand for?', 1, 1),
(6, 'Which storage type is typically fastest?', 1, 2),
(6, 'What is the main function of an operating system?', 1, 3),
(6, 'Which of these is an input device?', 1, 4),
(6, 'Binary uses which two digits?', 1, 5);

INSERT INTO options (question_id, option_text, is_correct, sort_order) VALUES
(26, 'Central Processing Unit', 1, 1), (26, 'Computer Personal Unit', 0, 2), (26, 'Central Program Utility', 0, 3), (26, 'Core Processing Utility', 0, 4),
(27, 'RAM', 1, 1), (27, 'Hard Disk Drive', 0, 2), (27, 'DVD', 0, 3), (27, 'USB Flash Drive', 0, 4),
(28, 'Manage hardware and software resources', 1, 1), (28, 'Browse the internet only', 0, 2), (28, 'Create documents', 0, 3), (28, 'Play media files', 0, 4),
(29, 'Keyboard', 1, 1), (29, 'Monitor', 0, 2), (29, 'Printer', 0, 3), (29, 'Speaker', 0, 4),
(30, '0 and 1', 1, 1), (30, '1 and 2', 0, 2), (30, 'A and B', 0, 3), (30, 'True and False only as text', 0, 4);

-- Movie Classics (quiz 7)
INSERT INTO questions (quiz_id, question_text, points, sort_order) VALUES
(7, 'Who directed the film Titanic (1997)?', 1, 1),
(7, 'Which film features the quote “May the Force be with you”?', 1, 2),
(7, 'In The Lion King, what is Simba’s father’s name?', 1, 3),
(7, 'Which animated film is about toys that come to life?', 1, 4),
(7, 'Who played Jack Sparrow in Pirates of the Caribbean?', 1, 5);

INSERT INTO options (question_id, option_text, is_correct, sort_order) VALUES
(31, 'James Cameron', 1, 1), (31, 'Steven Spielberg', 0, 2), (31, 'Christopher Nolan', 0, 3), (31, 'Ridley Scott', 0, 4),
(32, 'Star Wars', 1, 1), (32, 'Star Trek', 0, 2), (32, 'Avatar', 0, 3), (32, 'The Matrix', 0, 4),
(33, 'Mufasa', 1, 1), (33, 'Scar', 0, 2), (33, 'Rafiki', 0, 3), (33, 'Timon', 0, 4),
(34, 'Toy Story', 1, 1), (34, 'Finding Nemo', 0, 2), (34, 'Frozen', 0, 3), (34, 'Shrek', 0, 4),
(35, 'Johnny Depp', 1, 1), (35, 'Orlando Bloom', 0, 2), (35, 'Brad Pitt', 0, 3), (35, 'Tom Cruise', 0, 4);

-- Music Legends (quiz 8)
INSERT INTO questions (quiz_id, question_text, points, sort_order) VALUES
(8, 'Which band performed “Bohemian Rhapsody”?', 1, 1),
(8, 'Who is known as the “King of Pop”?', 1, 2),
(8, 'Which instrument has 88 keys?', 1, 3),
(8, 'The Beatles were originally from which city?', 1, 4),
(8, 'How many strings does a standard guitar usually have?', 1, 5);

INSERT INTO options (question_id, option_text, is_correct, sort_order) VALUES
(36, 'Queen', 1, 1), (36, 'The Beatles', 0, 2), (36, 'Pink Floyd', 0, 3), (36, 'ABBA', 0, 4),
(37, 'Michael Jackson', 1, 1), (37, 'Elvis Presley', 0, 2), (37, 'Prince', 0, 3), (37, 'Freddie Mercury', 0, 4),
(38, 'Piano', 1, 1), (38, 'Violin', 0, 2), (38, 'Flute', 0, 3), (38, 'Harp', 0, 4),
(39, 'Liverpool', 1, 1), (39, 'London', 0, 2), (39, 'Manchester', 0, 3), (39, 'New York', 0, 4),
(40, '6', 1, 1), (40, '4', 0, 2), (40, '5', 0, 3), (40, '8', 0, 4);
