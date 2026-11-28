<?php
$name = "Joy";
echo "Hi $name\n";
echo "Hello, $name! Welcome to the website.\n";

# array to store skills
$skills = ["JavaScript", "HTML", "CSS", "React", "Node.js"];
echo "Here are some of $name's skills: " . implode(", ", $skills) . "\n";

# associative array to store project details
$project = [
  "title" => "Portfolio Website",
  "description" => "A personal portfolio website to showcase my projects and skills.",
  "technologies" => ["HTML", "CSS", "JavaScript", "React"],
  "link" => "https://www.joyportfolio.com"
];
echo "Project Title: " . $project['title'] . "\n";
echo "Description: " . $project['description'] . "\n";
echo "Technologies Used: " . implode(", ", $project['technologies']) . "\n";
echo "Project Link: " . $project['link'] . "\n";

# loop through skills and display proficiency
foreach ($skills as $skill) {
  echo "$name is proficient in $skill.\n";
}

# function to greet user
function greetUser(string $userName): string {
  return "Hello, $userName! Nice to meet you.";
}
echo greetUser($name) . "\n";

# class to represent a user
class User {
  public string $name;
  public string $email;

  public function __construct(string $name, string $email) {
    $this->name = $name;
    $this->email = $email;
  }

  public function getUserInfo(): string {
    return "User Name: " . $this->name . ", Email: " . $this->email;
  }
}

$user1 = new User("Joy", "joy@example.com");
echo $user1->name . " " . $user1->email . "\n";
echo $user1->getUserInfo() . "\n";

# conditional statement to check if user has a specific skill
if (in_array("React", $project['technologies'])) {
  echo "$name is skilled in React!\n";
} elseif (in_array("Vue", $project['technologies'])) {
  echo "$name is skilled in Vue!\n";
} else {
  echo "$name is not skilled in React or Vue.\n";
}

# scope resolution operator example
class MathOperations {
  const PI = 3.14159;

  public static function getPi() {
    return self::PI;
  }
}
echo MathOperations::getPi() . "\n";

# function as argument callback example
function handle(string $path, callable $callback): void {
  echo $path . "->" . $callback();
}
handle("php/index.php", function() {
  return "This is a callback function example.\n";
});

?>
