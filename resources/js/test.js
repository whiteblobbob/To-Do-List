function deleteTask(id) {
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    fetch('/task/delete', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-Token': csrfToken
        },
        body: JSON.stringify({ id: id })
    }).then(response => {
        if (response.ok) {
            document.getElementById(id).remove();
        }
    });
}

function addTask() {
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const input = document.getElementById('task-input').value;

    fetch('/task/create', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-Token': csrfToken
        },
        body: JSON.stringify({ task: input })
    }).then(async (response) => {
        if (response.ok) {
            const list = document.getElementById('task-list');
            const data = (await response.json())['data'];
            const newTask = document.createElement('li');
            
            newTask.id = data['id'];
            newTask.innerHTML = `
                <p>${data['task']}</p>
                <button onclick="deleteTask('${data['id']}')">delete</button>
            `;

            list.appendChild(newTask);
        }
    })
}

// expose
window.deleteTask = deleteTask;
window.addTask = addTask;