const api = "./task.php";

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

        tds[3].textContent = task.complete_date;
        tds[3].classList.add('text-center');

        //actions
        const btnDelete = document.createElement('button');
        const btnEdit = document.createElement('button');

        btnDelete.innerHTML = 'Delete <i class="bi bi-trash"></i>';
        btnDelete.classList.add('btn', 'btn-danger', 'btn-delete-task');

        btnEdit.innerHTML = 'Edit <i class="bi bi-pen"></i>';
        btnEdit.classList.add('btn', 'btn-primary', 'btn-edit-task');

        // atributos do Bootstrap modal
        btnEdit.setAttribute('data-bs-toggle', 'modal');
        btnEdit.setAttribute('data-bs-target', '#edit-modal');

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

async function main() {
    const tasks = await getTasks();

    // Insert into session storage
    sessionStorage.setItem('tasks', JSON.stringify(tasks));

    const listContainer = document.getElementById('list-container');
    listContainer.appendChild(makeTaskTable(tasks));
}

main();