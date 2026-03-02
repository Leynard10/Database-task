const taskInput = document.getElementById('taskInput');
const addBtn = document.getElementById('addBtn');
const taskList = document.getElementById('taskList');

async function loadTasks() {
    const res = await fetch('api.php');
    const tasks = await res.json();
    taskList.innerHTML = tasks.map(t => `
        <li>
            <span>${t.task_name}</span>
            <button class="delete-btn" onclick="deleteTask(${t.id})">delete</button>
        </li>
    `).join('');
}

addBtn.onclick = async () => {
    const val = taskInput.value.trim();
    if (!val) return;
    await fetch('api.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ task_name: val })
    });
    taskInput.value = '';
    loadTasks();
};

async function deleteTask(id) {
    // You MUST use these characters:   (next to the number 1)
    await fetch(`api.php?id=${id}`, { 
        method: 'DELETE' 
    });
    loadTasks();
}
loadTasks();