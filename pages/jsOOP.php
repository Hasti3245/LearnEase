<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>JavaScript OOP Concepts</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <h1>JavaScript OOP Concepts</h1>
    <p>This page demonstrates the Object-Oriented Programming (OOP) concepts in JavaScript.</p>

    <h2>Objects and Constructors</h2>
    <p>In JavaScript, objects are created using constructors, which are functions that create objects.</p>
    <p>For example:</p>
    <code>function Person(name, age) { this.name = name; this.age = age; }</code>
    <p>Output:</p>
    <code>var person = new Person('John Doe', 30); console.log(person.name); console.log(person.age);</code>
    <p>Console output: <code>John Doe</code> and <code>30</code></p>

    <h2>Properties and Methods</h2>
    <p>Objects in JavaScript have properties, which are key-value pairs, and methods, which are functions that belong to the object.</p>
    <p>For example:</p>
    <code>function Person(name, age) { this.name = name; this.age = age; this.greet = function() { console.log(`Hello, my name is ${this.name} and I am ${this.age} years old.`); } }</code>
    <p>Output:</p>
    <code>var person = new Person('John Doe', 30); person.greet();</code>
    <p>Console output: <code>Hello, my name is John Doe and I am 30 years old.</code></p>

    <h2>Inheritance</h2>
    <p>JavaScript supports inheritance through the use of prototypes.</p>
    <p>For example:</p>
    <code>function Animal(name) { this.name = name; } Animal.prototype.sound = function() { console.log("The animal makes a sound."); }</code>
    <code>function Dog(name) { Animal.call(this, name); } Dog.prototype = Object.create(Animal.prototype); Dog.prototype.sound = function() { console.log("The dog barks."); }</code>
    <p>Output:</p>
    <code>var dog = new Dog('Fido'); dog.sound();</code>
    <p>Console output: <code>The dog barks.</code></p>

    <h2>Polymorphism</h2>
    <p>JavaScript supports polymorphism through the use of methods with the same name but different implementations.</p>
    <p>For example:</p>
    <code>function Animal(name) { this.name = name; } Animal.prototype.sound = function() { console.log("The animal makes a sound."); }</code>
    <code>function Dog(name) { Animal.call(this, name); } Dog.prototype.sound = function() { console.log("The dog barks."); }</code>
    <code>function Cat(name) { Animal.call(this, name); } Cat.prototype.sound = function() { console.log("The cat meows."); }</code>
    <p>Output:</p>
    <code>var dog = new Dog('Fido'); dog.sound(); var cat = new Cat('Whiskers'); cat.sound();</code>
    <p>Console output: <code>The dog barks.</code> and <code>The cat meows.</code></p>

    <h2>Encapsulation</h2>
    <p>JavaScript supports encapsulation through the use of closures, which allow objects to hide their internal state and behavior.</p>
    <p>For example:</p>
    <code>function Counter() { let count = 0; this.increment = function() { count++; } this.getCount = function() { return count; } }</code>
    <p>Output:</p>
    <code>var counter = new Counter(); counter.increment(); console.log(counter.getCount());</code>
    <p>Console output: <code>1</code></p>
  </div>

  <script>
    // Objects and Constructors
    function Person(name, age) { this.name = name; this.age = age; }
    var person = new Person('John Doe', 30);
    console.log(person.name);
    console.log(person.age);

    // Properties and Methods
    function Person(name, age) { this.name = name; this.age = age; this.greet = function() { console.log(`Hello, my name is ${this.name} and I am ${this.age} years old.`); } }
    var person = new Person('John Doe', 30);
    person.greet();

    // Inheritance
    function Animal(name) { this.name = name; }
    Animal.prototype.sound = function() { console.log("The animal makes a sound."); }
    function Dog(name) { Animal.call(this, name); }
    Dog.prototype = Object.create(Animal.prototype);
    Dog.prototype.sound = function() { console.log("The dog barks."); }
    var dog = new Dog('Fido');
    dog.sound();

    // Polymorphism
    function Animal(name) { this.name = name; }
    Animal.prototype.sound = function() { console.log("The animal makes a sound."); }
    function Dog(name) { Animal.call(this, name); }
    Dog.prototype.sound = function() { console.log("The dog barks."); }
    function Cat(name) { Animal.call(this, name); }
    Cat.prototype.sound = function() { console.log("The cat meows."); }
    var dog = new Dog('Fido');
    dog.sound();
    var cat = new Cat('Whiskers');
    cat.sound();

    // Encapsulation
    function Counter() { let count = 0; this.increment = function() { count++; } this.getCount = function() { return count; } }
    var counter = new Counter();
    counter.increment();
    console.log(counter.getCount());
  </script>
</body>
</html>