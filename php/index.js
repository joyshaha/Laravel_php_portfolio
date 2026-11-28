let name = "Joy";
console.log(`Hi ${name}`);
console.log(`Hello, ${name}! Welcome to the website.`);

const skills = ["JavaScript", "HTML", "CSS", "React", "Node.js"];
console.log(`Here are some of ${name}'s skills: ${skills.join(", ")}`);

const project = {
  title: "Portfolio Website",
  description: "A personal portfolio website to showcase my projects and skills.",
  technologies: ["HTML", "CSS", "JavaScript", "React"],
  link: "https://www.joyportfolio.com"
};
console.log(`Project Title: ${project.title}`);
console.log(`Description: ${project.description}`);
console.log(`Technologies Used: ${project.technologies.join(", ")}`);
console.log(`Project Link: ${project.link}`);

// loop through skills and display proficiency
skills.forEach(skill => {
  console.log(`${name} is proficient in ${skill}.`);
});

// function to greet user
function greetUser(userName) {
  return `Hello, ${userName}! Nice to meet you.`;
}
console.log(greetUser(name));

// class to represent a user
class User {
  constructor(name, email) {
    this.name = name;
    this.email = email;
  }

  getUserInfo() {
    return `User Name: ${this.name}, Email: ${this.email}`;
  }
}

const user1 = new User("Joy", "joy@example.com");
console.log(user1.name + " " + user1.email);
console.log(user1.getUserInfo());


// conditional statement to check if user has a specific skill
if (project.technologies.includes("React")) {
  console.log(`${name} is skilled in React!`);
} else if (project.technologies.includes("Vue")) {
  console.log(`${name} is skilled in Vue!`);
} else {
  console.log(`${name} is not skilled in React or Vue.`);
}

// scope resulation operator example
class Developer {
  static role = "Frontend Developer";

  static getRole() {
    return `The role of the developer is: ${this.role}`;
  }
}

console.log(Developer.getRole());

// function as argument callback example
function handle(path, callback) {
    console.log(path + "->" + callback());
}
handle("php/index.js", () => "This is a callback function example.");