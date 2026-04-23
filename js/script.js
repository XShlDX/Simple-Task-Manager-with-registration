const menu = document.querySelector(".menu");
const profile = document.querySelector(".profile-btn");
const exit = document.querySelector(".exit-btn");
const asideBtn = document.querySelector(".asIcToDo");
const bar = document.querySelector(".bar");
const tasks = document.querySelector(".tasks-hidden");
const task = document.querySelectorAll(".task-hidden");
const t1 = document.getElementById("t1");
const t2 = document.getElementById("t2");
const t3 = document.getElementById("t3");

const list = document.querySelector(".today");

const addBtn = document.querySelector(".add-btn");
const addBox = document.querySelector(".addbox");


const popup = document.getElementById("popup");
const deleteBtn = document.getElementById("deleteBtn");
const editBtn = document.getElementById("editBtn");
const closeBtn = document.getElementById("closeBtn");

const editArea = document.getElementById("editArea");
const editText = document.getElementById("editText");
const editDate = document.getElementById("editDate");
const saveBtn = document.getElementById("saveBtn");

let currentId = null;


menu.addEventListener('click', ()=> {
    let TimerLeft = 1;
    menu.classList.add("disabled");

    const timer = setInterval(()=>{
        TimerLeft--
        if(TimerLeft === 0){
            clearInterval(timer);
            menu.classList.remove("disabled");
        }
    }, 500);

    profile.classList.toggle("show");
    exit.classList.toggle("show")
});


asideBtn.addEventListener('click', ()=> {
    if(bar.classList.contains("bar")){
        bar.classList.replace("bar", "bar-visible");
        tasks.classList.replace("tasks-hidden", "tasks")
        task.forEach(el => el.classList.replace("task-hidden", "task"));
        t1.textContent = "Жоспарланған";
        t2.textContent = "Бүгін";
        t3.textContent = "Өткен";
    } else {
        bar.classList.replace("bar-visible", "bar"); 
        tasks.classList.replace( "tasks", "tasks-hidden")
        task.forEach(el => el.classList.replace("task", "task-hidden"));
        t1.textContent = "Жос";
        t2.textContent = "Бүг";
        t3.textContent = "Өтк";
    }
});


t1.addEventListener('click', ()=>{
    list.className = '';
    list.classList.add('planned');
});

t2.addEventListener('click', ()=>{
    list.className = '';
    list.classList.add('today');
});

t3.addEventListener('click', ()=>{
    list.className = '';
    list.classList.add('past');
});

addBtn.addEventListener('click', ()=>{
    if(addBox.innerHTML === ''){
        addBox.innerHTML = `
        <form method="POST">
            <input type="text" name="text" class="text-add"/>
            <input type="date" name="date" class="time-add"/>
            <button name="add">OK</button>
        </form>
        `;
    } else {
        addBox.innerHTML = '';
    }
});

    list.addEventListener("click", (e)=>{
        if(e.target.classList.contains("delete-btn")){
            const id = e.target.dataset.id;

            if(confirm("Жою?")){
                window.location.href = `?delete=${id}`;
            }
        }
    });

let pressTimer;

list.addEventListener("mousedown", (e)=>{
    const li = e.target.closest("li");
    if(!li) return;

    pressTimer = setTimeout(()=>{
        showMenu(li);
    }, 700);
});

list.addEventListener("mouseup", ()=> clearTimeout(pressTimer));
list.addEventListener("mouseleave", ()=> clearTimeout(pressTimer));

function showMenu(li){
    currentId = li.dataset.id;

    const text = li.querySelector(".task-text").textContent;
    const date = li.dataset.date;

    editText.value = text;
    editDate.value = date;

    editArea.style.display = "none";
    popup.style.display = "flex";
}

deleteBtn.onclick = () => {
    window.location.href = `?delete=${currentId}`;
};

editBtn.onclick = () => {
    editArea.style.display = "block";
};

saveBtn.onclick = (e) => {
    e.preventDefault();

    const formData = new FormData();
    formData.append("id", currentId);
    formData.append("text", editText.value);
    formData.append("date", editDate.value);
    formData.append("edit", true);

    fetch("list.php", {
        method: "POST",
        body: formData
    }).then(() => location.reload());
};

closeBtn.onclick = () => {
    popup.style.display = "none";
    editArea.style.display = "none";
};

popup.addEventListener("click", (e)=>{
    if(e.target === popup){
        popup.style.display = "none";
        editArea.style.display = "none";
    }
});

list.addEventListener("click", (e)=>{
    const li = e.target.closest("li");
    if(!li) return;

    const id = li.dataset.id;

    fetch("../php/toggle.php", {
        method: "POST",
        headers: {"Content-Type": "application/x-www-form-urlencoded"},
        body: `id=${id}`
    }).then(()=> li.classList.toggle("done"));
});

function filterTasks(type){
    const items = document.querySelectorAll("li");
    const today = new Date().toISOString().split("T")[0];

    items.forEach(li=>{
        const date = li.dataset.date;

        if(type === "today"){
            li.style.display = (date === today) ? "block" : "none";
        }
        if(type === "past"){
            li.style.display = (date < today) ? "block" : "none";
        }
        if(type === "planned"){
            li.style.display = (date > today) ? "block" : "none";
        }
    });
}

t1.onclick = ()=> filterTasks("planned");
t2.onclick = ()=> filterTasks("today");
t3.onclick = ()=> filterTasks("past");