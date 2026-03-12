<!DOCTYPE html>
<html>

<head>
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <div class="container mt-4">
        <h3>Task Manager</h3>

        <input type="text" id="taskTitle" class="form-control mb-2" placeholder="New Task">
        <button onclick="addTask()" class="btn btn-success mb-3">Add</button>

        <ul id="tasks" class="list-group"></ul>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

    <script>
        // grab DOM elements explicitly to avoid conflicts with globals (e.g. window.title)
        const taskTitleInput = document.getElementById('taskTitle');
        const tasksList = document.getElementById('tasks');

        let token = localStorage.getItem('token');

        if (!token) {
            // not authenticated, send to login page
            window.location = '/login';
        }

        axios.defaults.headers.common['Authorization'] = 'Bearer ' + token;

        function loadTasks() {
            axios.get('/api/tasks').then(res => {
                let html = '';
                res.data.forEach(task => {
                    html += `<li class="list-group-item d-flex justify-content-between">
                        ${task.title}
                        <button onclick="deleteTask(${task.id})" class="btn btn-danger btn-sm">X</button>
                     </li>`;
                });
                tasksList.innerHTML = html;
            }).catch(err => {
                // unauthorized or other error -> redirect
                if (err.response && err.response.status === 401) {
                    localStorage.removeItem('token');
                    window.location = '/login';
                }
            });
        }

        function addTask() {
            if (!taskTitleInput.value.trim()) return;
            axios.post('/api/tasks', {
                title: taskTitleInput.value
            }).then(() => {
                taskTitleInput.value = '';
                loadTasks();
            }).catch(err => {
                if (err.response && err.response.status === 401) {
                    localStorage.removeItem('token');
                    window.location = '/login';
                }
            });
        }

        function deleteTask(id) {
            axios.delete('/api/tasks/' + id).then(() => {
                loadTasks();
            }).catch(err => {
                if (err.response && err.response.status === 401) {
                    localStorage.removeItem('token');
                    window.location = '/login';
                }
            });
        }

        loadTasks();
    </script>

</body>

</html>
