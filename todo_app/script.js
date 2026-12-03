
// Select HTML elements using querySelector
const todoForm = document.querySelector("#todo-form");
const todoInput = document.querySelector("#todo-input");
const todoList = document.querySelector("#todo-list");

// Load saved tasks from localStorage
let todos = JSON.parse(localStorage.getItem("todos")) || [];

// Save tasks to localStorage
function saveTodos() {
    localStorage.setItem("todos", JSON.stringify(todos));
}

// Create and display tasks using DOM methods
function renderTodos() {
    todoList.innerHTML = "";

    todos.forEach((todo) => {
        const li = document.createElement("li");
        li.dataset.id = todo.id;

        const taskText = document.createElement("span");
        taskText.textContent = todo.text;

        if (todo.completed) {
            taskText.classList.add("completed");
        }

        const completeButton = document.createElement("button");
        completeButton.textContent = todo.completed ? "Undo" : "Complete";
        completeButton.classList.add("complete-btn");

        const deleteButton = document.createElement("button");
        deleteButton.textContent = "Delete";
        deleteButton.classList.add("delete-btn");

        li.appendChild(taskText);
        li.appendChild(completeButton);
        li.appendChild(deleteButton);

        todoList.appendChild(li);
    });
}

// Add a new task
todoForm.addEventListener("submit", function (event) {
    event.preventDefault();

    const task = todoInput.value.trim();

    if (task === "") {
        return;
    }

    const newTodo = {
        id: Date.now().toString(),
        text: task,
        completed: false
    };

    todos.push(newTodo);

    saveTodos();
    renderTodos();

    todoInput.value = "";
});

// Event delegation for Complete and Delete buttons
todoList.addEventListener("click", function (event) {
    const li = event.target.closest("li");

    if (!li || !todoList.contains(li)) return;

    const todoId = li.dataset.id;

    // Mark task as completed or undo completion
    if (event.target.classList.contains("complete-btn")) {
        todos = todos.map((todo) => {
            if (todo.id === todoId) {
                return { ...todo, completed: !todo.completed };
            }
            return todo;
        });

        saveTodos();
        renderTodos();
    }

    // Delete task using removeChild()
    if (event.target.classList.contains("delete-btn")) {
        todoList.removeChild(li);

        todos = todos.filter((todo) => todo.id !== todoId);

        saveTodos();
    }
});

// Restore saved tasks when the page loads
renderTodos();
