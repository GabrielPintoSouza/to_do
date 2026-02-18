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

async function main() {
    const tasks = await getTasks();

    // Insert into session storage
    sessionStorage.setItem('tasks', JSON.stringify(tasks));
}

main();