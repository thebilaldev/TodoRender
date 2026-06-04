<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>TaskBloom</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: "Segoe UI", Arial, sans-serif;
            background:
                radial-gradient(circle at top left, rgba(255, 184, 107, 0.35), transparent 34%),
                radial-gradient(circle at bottom right, rgba(89, 168, 255, 0.28), transparent 32%),
                linear-gradient(135deg, #fff7ed 0%, #eef7ff 100%);
            color: #263238;
            display: flex;
            justify-content: center;
            padding: 48px 16px;
        }

        .todo-app {
            width: 100%;
            max-width: 520px;
            background: rgba(255, 255, 255, 0.88);
            border: 1px solid rgba(255, 255, 255, 0.8);
            border-radius: 22px;
            padding: 26px;
            box-shadow: 0 22px 60px rgba(68, 85, 105, 0.18);
            backdrop-filter: blur(12px);
        }

        h1 {
            margin: 0;
            font-size: 34px;
            text-align: center;
            color: #1f2937;
        }

        .subtitle {
            margin: 8px 0 22px;
            text-align: center;
            color: #6b7280;
        }

        .add-form {
            display: flex;
            gap: 10px;
            margin-bottom: 18px;
        }

        input {
            flex: 1;
            border: 1px solid #d7e0ea;
            border-radius: 14px;
            padding: 14px 15px;
            font-size: 16px;
            outline: none;
            background: #fbfdff;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        input:focus {
            border-color: #60a5fa;
            box-shadow: 0 0 0 4px rgba(96, 165, 250, 0.18);
        }

        button {
            border: 0;
            border-radius: 14px;
            padding: 12px 16px;
            background: linear-gradient(135deg, #2563eb, #14b8a6);
            color: white;
            cursor: pointer;
            font-size: 15px;
            font-weight: 700;
            transition: transform 0.15s, box-shadow 0.15s, opacity 0.15s;
            box-shadow: 0 8px 18px rgba(37, 99, 235, 0.2);
        }

        button:hover {
            transform: translateY(-1px);
            box-shadow: 0 10px 22px rgba(37, 99, 235, 0.24);
        }

        button:active {
            transform: translateY(0);
        }

        button.secondary {
            background: #eef2f7;
            color: #475569;
            box-shadow: none;
        }

        button.danger {
            background: #fb7185;
            box-shadow: 0 8px 18px rgba(251, 113, 133, 0.22);
        }

        .filters {
            display: flex;
            gap: 10px;
            margin-bottom: 18px;
            padding: 6px;
            background: #f1f5f9;
            border-radius: 18px;
        }

        .filters button {
            flex: 1;
        }

        .filters button.active {
            background: white;
            color: #2563eb;
            box-shadow: 0 7px 18px rgba(148, 163, 184, 0.22);
        }

        .filters button:hover {
            transform: none;
            box-shadow: none;
        }

        .filters button.active:hover {
            box-shadow: 0 7px 18px rgba(148, 163, 184, 0.22);
        }

        .list-wrap {
            background: #f8fafc;
            border: 1px solid #e5edf5;
            border-radius: 18px;
            padding: 10px;
            min-height: 96px;
        }

        .todo-list {
            list-style: none;
            padding: 0;
            margin: 0;
            display: grid;
            gap: 10px;
        }

        .todo {
            display: flex;
            align-items: center;
            gap: 12px;
            border: 1px solid #e6edf5;
            border-radius: 16px;
            padding: 12px;
            background: white;
            box-shadow: 0 8px 18px rgba(100, 116, 139, 0.08);
        }

        .todo::before {
            content: "";
            width: 7px;
            align-self: stretch;
            border-radius: 999px;
            background: linear-gradient(#60a5fa, #2dd4bf);
        }

        .todo input[type="checkbox"] {
            flex: 0 0 auto;
            width: 20px;
            height: 20px;
            accent-color: #14b8a6;
        }

        .todo span {
            flex: 1;
            overflow-wrap: anywhere;
            line-height: 1.35;
        }

        .todo.done {
            opacity: 0.72;
        }

        .todo.done span {
            color: #777;
            text-decoration: line-through;
        }

        .todo .delete {
            padding: 8px 11px;
            border-radius: 12px;
            font-size: 13px;
            box-shadow: none;
        }

        .bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-top: 16px;
            color: #64748b;
            font-size: 14px;
        }

        #count {
            background: #eef7ff;
            border: 1px solid #d8ebff;
            color: #2563eb;
            border-radius: 999px;
            padding: 8px 12px;
            font-weight: 700;
        }

        .empty {
            text-align: center;
            color: #94a3b8;
            padding: 30px 0;
        }

        @media (max-width: 480px) {
            body {
                padding: 20px 12px;
            }

            .todo-app {
                padding: 20px;
                border-radius: 18px;
            }

            h1 {
                font-size: 30px;
            }

            .add-form,
            .bottom {
                flex-direction: column;
                align-items: stretch;
            }

            .filters {
                gap: 6px;
            }
        }
    </style>
</head>
<body>
    <main class="todo-app">
        <h1>TaskBloom</h1>
        <p class="subtitle">Grow your day one task at a time.</p>

        <form class="add-form" id="addForm">
            <input id="todoInput" type="text" placeholder="Add a task" autocomplete="off" required>
            <button type="submit">Add</button>
        </form>

        <div class="filters">
            <button class="secondary active" type="button" data-filter="all">All</button>
            <button class="secondary" type="button" data-filter="active">Active</button>
            <button class="secondary" type="button" data-filter="done">Done</button>
        </div>

        <div class="list-wrap">
            <ul class="todo-list" id="todoList"></ul>
        </div>

        <div class="bottom">
            <span id="count">0 tasks</span>
            <button class="danger" type="button" id="clearDone">Clear done</button>
        </div>
    </main>

    <script>
        const addForm = document.getElementById('addForm');
        const todoInput = document.getElementById('todoInput');
        const todoList = document.getElementById('todoList');
        const count = document.getElementById('count');
        const clearDone = document.getElementById('clearDone');
        const filterButtons = document.querySelectorAll('[data-filter]');
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

        let todos = [];
        let filter = 'all';

        async function api(path, options = {}) {
            const response = await fetch(path, {
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    ...options.headers
                },
                ...options
            });

            if (!response.ok) {
                throw new Error('Request failed');
            }

            return response.json();
        }

        async function loadTodos() {
            todoList.innerHTML = '<li class="empty">Loading tasks...</li>';
            todos = await api('/todos');
            renderTodos();
        }

        function visibleTodos() {
            if (filter === 'active') {
                return todos.filter(todo => !todo.done);
            }

            if (filter === 'done') {
                return todos.filter(todo => todo.done);
            }

            return todos;
        }

        function renderTodos() {
            const items = visibleTodos();

            if (!items.length) {
                todoList.innerHTML = '<li class="empty">No tasks here.</li>';
            } else {
                todoList.innerHTML = items.map(todo => `
                    <li class="todo ${todo.done ? 'done' : ''}">
                        <input type="checkbox" ${todo.done ? 'checked' : ''} data-toggle="${todo.id}" aria-label="Mark task done">
                        <span>${escapeHtml(todo.text)}</span>
                        <button class="delete danger" type="button" data-delete="${todo.id}">Delete</button>
                    </li>
                `).join('');
            }

            const remaining = todos.filter(todo => !todo.done).length;
            count.textContent = `${remaining} ${remaining === 1 ? 'task' : 'tasks'} left`;
        }

        function escapeHtml(text) {
            return text.replace(/[&<>"']/g, char => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[char]));
        }

        addForm.addEventListener('submit', async event => {
            event.preventDefault();

            const text = todoInput.value.trim();
            if (!text) {
                return;
            }

            const todo = await api('/todos', {
                method: 'POST',
                body: JSON.stringify({ text })
            });

            todos.unshift(todo);
            todoInput.value = '';
            renderTodos();
        });

        todoList.addEventListener('click', async event => {
            const toggleId = event.target.dataset.toggle;
            const deleteId = event.target.dataset.delete;

            if (toggleId) {
                const todo = todos.find(item => String(item.id) === toggleId);
                const updatedTodo = await api(`/todos/${toggleId}`, {
                    method: 'PATCH',
                    body: JSON.stringify({ done: !todo.done })
                });

                todos = todos.map(item => String(item.id) === toggleId ? updatedTodo : item);
            }

            if (deleteId) {
                await api(`/todos/${deleteId}`, {
                    method: 'DELETE'
                });

                todos = todos.filter(todo => String(todo.id) !== deleteId);
            }

            renderTodos();
        });

        filterButtons.forEach(button => {
            button.addEventListener('click', () => {
                filter = button.dataset.filter;
                filterButtons.forEach(item => item.classList.remove('active'));
                button.classList.add('active');
                renderTodos();
            });
        });

        clearDone.addEventListener('click', async () => {
            await api('/todos-completed', {
                method: 'DELETE'
            });

            todos = todos.filter(todo => !todo.done);
            renderTodos();
        });

        loadTodos().catch(() => {
            todoList.innerHTML = '<li class="empty">Could not load tasks.</li>';
        });
    </script>
</body>
</html>
