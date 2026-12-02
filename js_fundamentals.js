
// ==========================================
// WEEK 2 - DAY 3: JAVASCRIPT FUNDAMENTALS
// ==========================================

// 1. Arrow function
const greet = (name) => {
    return `Hello, ${name}! Welcome to JavaScript.`;
};

// 2. Default parameters
const calculateArea = (length, width = 5) => {
    return length * width;
};

// 3. Rest operator
const calculateTotal = (...numbers) => {
    return numbers.reduce((total, num) => total + num, 0);
};

// 4. Spread operator
const mergeArrays = (arr1, arr2) => {
    return [...arr1, ...arr2];
};

// 5. Array map()
const doubleNumbers = (numbers) => {
    return numbers.map(num => num * 2);
};

// 6. Array filter()
const getEvenNumbers = (numbers) => {
    return numbers.filter(num => num % 2 === 0);
};

// 7. Array reduce()
const calculateAverage = (numbers) => {
    if (numbers.length === 0) return 0;
    return numbers.reduce((sum, num) => sum + num, 0) / numbers.length;
};

// 8. Object destructuring
const getStudentDetails = (student) => {
    const { name, age, course } = student;
    return `${name} is ${age} years old and studies ${course}.`;
};

// 9. Template literals and arrow functions
const createProduct = (name, price = 100) => {
    return {
        name,
        price,
        description: `${name} costs ₹${price}.`
    };
};

// 10. Spread operator with objects
const updateStudent = (student, updates) => {
    return { ...student, ...updates };
};

// ==========================================
// TESTING ALL 10 FUNCTIONS
// ==========================================

console.log("1. Greeting:", greet("Rimjhim"));

console.log("2. Area:", calculateArea(10));

console.log("3. Total:", calculateTotal(10, 20, 30, 40));

console.log("4. Merged Arrays:", mergeArrays([1, 2], [3, 4]));

console.log("5. Doubled Numbers:", doubleNumbers([1, 2, 3, 4]));

console.log("6. Even Numbers:", getEvenNumbers([1, 2, 3, 4, 5, 6]));

console.log("7. Average:", calculateAverage([70, 80, 90]));

console.log("8. Student:", getStudentDetails({
    name: "Rimjhim",
    age: 21,
    course: "BCA"
}));

console.log("9. Product:", createProduct("Laptop", 50000));

console.log("10. Updated Student:", updateStudent(
    { name: "Rimjhim", course: "BCA" },
    { course: "Full Stack Development" }
));

// ==========================================
// PROMISE-BASED ASYNCHRONOUS PROGRAMMING
// ==========================================

// 1. Creating a Promise
const fetchUserPromise = () => {
    return new Promise((resolve, reject) => {
        const success = true;

        setTimeout(() => {
            if (success) {
                resolve({
                    id: 1,
                    name: "Rimjhim",
                    role: "Full Stack Developer"
                });
            } else {
                reject(new Error("Failed to fetch user"));
            }
        }, 1000);
    });
};

// 2. Using .then() and .catch()
fetchUserPromise()
    .then(user => {
        console.log("\nPromise Success:", user);
    })
    .catch(error => {
        console.error("Promise Error:", error.message);
    });

// 3. Using async/await
const getUserData = async () => {
    try {
        const user = await fetchUserPromise();
        console.log("\nAsync/Await Success:", user);
    } catch (error) {
        console.error("Async/Await Error:", error.message);
    }
};

getUserData();


// ==========================================
// FETCH API - JSONPLACEHOLDER
// ==========================================

const fetchUsers = async () => {
    try {
        console.log("\nFetching users from API...");

        const response = await fetch(
            "https://jsonplaceholder.typicode.com/users"
        );

        // Check whether the request was successful
        if (!response.ok) {
            throw new Error(`HTTP Error: ${response.status}`);
        }

        // Convert response into JSON
        const users = await response.json();

        console.log("\nAPI Data Successfully Retrieved!");

        // Display first 5 users
        users.slice(0, 5).forEach(user => {
            console.log({
                name: user.name,
                email: user.email,
                city: user.address.city
            });
        });

    } catch (error) {
        console.error("\nAPI Fetch Error:", error.message);
    }
};

// Execute API function
fetchUsers();

// ==========================================
// ERROR HANDLING TEST
// ==========================================

const testErrorHandling = async () => {
    try {
        const response = await fetch(
            "https://jsonplaceholder.typicode.com/invalid-endpoint"
        );

        if (!response.ok) {
            throw new Error(`HTTP Error: ${response.status}`);
        }

        const data = await response.json();
        console.log("Data:", data);

    } catch (error) {
        console.error("Handled Error:", error.message);
    }
};

testErrorHandling();
