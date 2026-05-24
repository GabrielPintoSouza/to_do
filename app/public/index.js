const api = "http://localhost:8888/tasks";

async function getTasks() {
    try {
        const response = await fetch(api);

        if (!response.ok) {
            throw new Error('Request error:' + response.status);
        }

        const tasks = await response.json();

        return tasks;
    } catch (error) {
        console.error('Error when searching for tasks: ', error);
        return [];
    }
}

async function deleteTask(taskId) {
    const response = await fetch(`${api}/${taskId}`, {
        method: 'DELETE'
    });

    if (!response.ok) {
        throw new Error('Erro ao deletar tarefa');
    }

    return response.json();
}

async function completeTask(taskId) {
    const response = await fetch(api, {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ id: taskId, status: 1 })
    });

    if (!response.ok) {
        throw new Error('Erro ao deletar tarefa');
    }

    return response.json();
}

//refactor
function makeTaskTable(tasks) {
    const columNumber = 5;

    const table = document.createElement('table');
    table.classList.add('table', 'table-hover');

    const thead = document.createElement('thead');
    thead.classList.add('table-dark');
    const trHead = document.createElement('tr');

    const tbody = document.createElement('tbody');

    //colums
    let colums = [];

    for (let i = 0; i < columNumber; i++) {
        colums.push(document.createElement('th'));
    }

    colums[0].textContent = '#';
    colums[1].textContent = 'Title';

    //description colum
    colums[2].textContent = 'Description';
    colums[2].classList.add('col-4');

    colums[3].textContent = 'Completion deadline';
    colums[4].textContent = 'Actions';

    for (const colum of colums) {
        trHead.appendChild(colum);
    }

    thead.appendChild(trHead);

    let rows = [];

    tasks.forEach((task, index) => {
        const row = document.createElement('tr');

        //tds
        let tds = [];

        for (let i = 0; i < columNumber; i++) {
            tds.push(document.createElement('td'));
        }

        tds[0].textContent = index + 1;
        tds[1].textContent = task.title;
        tds[2].textContent = task.description;

        tds[3].textContent = task.complete_date.split(' ')[0];
        tds[3].classList.add('text-center');

        //actions
        const btnDelete = document.createElement('button');
        const btnEdit = document.createElement('button');

        btnDelete.innerHTML = '<i class="bi bi-trash"></i>';
        btnDelete.classList.add('btn', 'btn-danger', 'btn-delete-task');
        btnDelete.dataset.taskId = task.id;
        btnDelete.title = 'Delete task';

        btnEdit.innerHTML = '<i class="bi bi-pen"></i>';
        btnEdit.classList.add('btn', 'btn-primary', 'btn-edit-task');
        btnEdit.title = 'Edit task';

        if (task.status == 0) {
            const btnCheck = document.createElement('button');
            btnCheck.innerHTML = '<i class="bi bi-check2-circle"></i>';
            btnCheck.classList.add('btn', 'btn-success', 'btn-check-task', 'me-2');
            btnCheck.dataset.taskId = task.id;
            btnCheck.title = 'Check Task';

            tds[4].appendChild(btnCheck);
        } else {
            row.classList.add('table-success');
        }

        // attributes bootstrap modal
        btnEdit.setAttribute('data-bs-toggle', 'modal');
        btnEdit.setAttribute('data-bs-target', '#edit-modal');
        btnEdit.dataset.taskId = task.id;

        btnEdit.classList.add('me-2'); // margin-end

        tds[4].appendChild(btnEdit);
        tds[4].appendChild(btnDelete);

        for (const td of tds) {
            row.appendChild(td);
        }

        rows.push(row);
    });

    for (const row of rows) {
        tbody.appendChild(row);
    }

    table.appendChild(thead);
    table.appendChild(tbody);

    return table;
}

function getTaskFromSession(taskId) {
    const tasks = JSON.parse(sessionStorage.getItem('tasks')) || [];
    return tasks.find(task => task.id == taskId);
}

//create
document.getElementById('taskForm').addEventListener('submit', async function (e) {
    e.preventDefault(); // impede envio padrão

    const form = e.target;

    const data = {
        title: form.title.value,
        date: form.date.value,
        description: form.description.value
    };

    try {
        const response = await fetch(api, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
        });

        const result = await response.json();

        console.log(result);

        if (!response.ok) {
            alert('Erro ao criar task');
            return;
        }

        window.location.reload();
    } catch (error) {
        console.error('Erro:', error);
    }
});

//edit
document.getElementById('editForm').addEventListener('submit', async function (e) {
    e.preventDefault(); // impede envio padrão

    const form = e.target;

    const data = {
        title: form['edit-title'].value,
        date: form['edit-date'].value,
        description: form['edit-description'].value,
        id: form['edit-id'].value
    };

    try {
        const response = await fetch(api, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
        });

        const result = await response.json();

        console.log(result);

        if (!response.ok) {
            alert('Erro ao editar task');
            return;
        }

        window.location.reload();
    } catch (error) {
        console.error('Erro:', error);
    }
});

async function main() {
    const tasks = await getTasks();

    // Insert into session storage
    sessionStorage.setItem('tasks', JSON.stringify(tasks));

    const listContainer = document.getElementById('list-container');
    listContainer.innerHTML = ''; // limpa antes

    if (!tasks || tasks.length === 0) {
        listContainer.innerHTML = `
        <div class="alert alert-warning text-center">
            Any task found
        </div>
    `;
    } else {
        listContainer.appendChild(makeTaskTable(tasks));
    }

    //autofill modal edit
    document.addEventListener('click', function (e) {
        const btn = e.target.closest('.btn-edit-task');
        if (!btn) return;

        const taskId = btn.dataset.taskId;
        const task = getTaskFromSession(taskId);

        if (!task) {
            console.error('Task não encontrada:', taskId);
            return;
        }

        document.getElementById('edit-id').value = task.id;
        document.getElementById('edit-title').value = task.title;
        document.getElementById('edit-description').value = task.description;
        document.getElementById('edit-date').value = task.complete_date.split(' ')[0];
    });

    document.addEventListener('click', async function (e) {
        const btn = e.target.closest('.btn-delete-task');
        if (!btn) return;

        const taskId = btn.dataset.taskId;

        if (!confirm('Do you really want to delete this task?')) return;

        try {
            await deleteTask(taskId);
            location.reload();
        } catch (err) {
            alert('Unable to delete task');
            console.error(err);
        }
    });

    document.addEventListener('click', async function (e) {
        const btn = e.target.closest('.btn-check-task');
        if (!btn) return;

        const taskId = btn.dataset.taskId;

        if (!confirm('Do you really want to complete this task?')) return;

        try {
            await completeTask(taskId);
            location.reload();
        } catch (err) {
            alert('Unable to complete task');
            console.error(err);
        }
    });
}

main();