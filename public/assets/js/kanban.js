document.addEventListener("DOMContentLoaded", function () {

const board = document.getElementById("shtr-kanban-board");
if (!board) return;

const projectId = board.dataset.project;

let socket = null;


/* =========================
WEBSOCKET
========================= */

function initWebSocket() {

socket = new WebSocket("ws://localhost:8080/shtr");

socket.onopen = () => {

console.log("WebSocket connected");

socket.send(JSON.stringify({
type: "join",
user_id: SHTR.user_id,
name: SHTR.display_name,
project_id: projectId
}));

};

socket.onmessage = (event) => {

const data = JSON.parse(event.data);

if(data.project_id && data.project_id != projectId) return;

/* tasks realtime */
if(
data.type === "task_updated" ||
data.type === "task_created" ||
data.type === "task_deleted" ||
data.type === "status_changed"
){
loadTasks();
}

/* realtime assign */
if(data.type === "task_assigned"){
loadTasks();
}

/* comments realtime */
if(data.type === "comment_added"){
loadComments(data.task_id);
}

/* presence system */
if(data.type === "presence_update"){

const container = document.getElementById("online-users");

if(!container) return;

container.innerHTML = "";

data.users.forEach(user => {

const el = document.createElement("span");
el.className = "online-user";
el.innerText = user.name;

container.appendChild(el);

});

}

/* mention notification */

if(data.type==="mention_notification"){

if(data.username===SHTR.current_user){

showMentionToast(data);

}

}

/* ACTIVITY STREAM */

if(data.type === "activity"){
addActivity(data.text);
}

};

socket.onclose = () => {

console.log("WebSocket closed reconnecting");

setTimeout(initWebSocket,2000);

};

}

initWebSocket();


/* =========================
LOAD USERS (ASSIGNEE)
========================= */

async function loadUsers(){

const select = document.getElementById("task-assignee");
if(!select) return;

select.innerHTML = `<option value="">Unassigned</option>`;

fetch(`/wp-json/shtr/v1/users?search=`)

.then(res=>res.json())

.then(res=>{

if(!res.data) return;

res.data.forEach(user=>{

const opt=document.createElement("option");

opt.value=user.id;
opt.textContent=user.name;

select.appendChild(opt);

});

});

}


/* =========================
COLUMNS
========================= */

const columns = {
todo: document.querySelector(".kanban-column[data-status='todo'] .kanban-tasks"),
progress: document.querySelector(".kanban-column[data-status='progress'] .kanban-tasks"),
done: document.querySelector(".kanban-column[data-status='done'] .kanban-tasks")
};


/* =========================
MODAL
========================= */

const modal = document.getElementById("task-modal");
const modalTitle = document.getElementById("task-title");
const modalDesc = document.getElementById("task-desc");
const modalPriority = document.getElementById("task-priority");
const modalDue = document.getElementById("task-due");
const modalAssignee = document.getElementById("task-assignee");

const saveBtn = document.getElementById("task-save");

const activityList = document.getElementById("task-activity-list");

const commentsList = document.getElementById("task-comments-list");
const commentInput = document.getElementById("task-comment-input");
const commentSend = document.getElementById("task-comment-send");

let editingTask = null;


/* =========================
UTILS
========================= */

function md5(string){
return CryptoJS.MD5(string).toString();
}

function timeAgo(date){

const seconds = Math.floor((new Date() - new Date(date)) / 1000);

const intervals = [
{label:"year",seconds:31536000},
{label:"month",seconds:2592000},
{label:"day",seconds:86400},
{label:"hour",seconds:3600},
{label:"minute",seconds:60}
];

for(let i of intervals){
const count = Math.floor(seconds / i.seconds);
if(count >= 1){
return count + " " + i.label + (count>1?"s":"") + " ago";
}
}

return "just now";

}

function formatMentions(text){
return text.replace(/@([a-zA-Z0-9_]+)/g,'<span class="mention">@$1</span>');
}


/* =========================
COMMENTS
========================= */

function loadComments(taskId){

commentsList.innerHTML = "<p>Loading comments...</p>";

fetch(`/wp-json/shtr/v1/tasks/${taskId}/comments`)
.then(res=>res.json())
.then(res=>{

if(!res.data || res.data.length === 0){
commentsList.innerHTML="<p>No comments yet</p>";
return;
}

let html="";

res.data.forEach(c=>{

const avatar=`https://www.gravatar.com/avatar/${md5(c.user_email)}?s=40`;

html+=`
<div class="task-comment">
<img class="comment-avatar" src="${avatar}">
<div class="comment-body">
<div class="comment-header">
<strong>${c.display_name}</strong>
<span class="comment-time">${timeAgo(c.created_at)}</span>
</div>
<p>${formatMentions(c.comment)}</p>
</div>
</div>
`;

});

commentsList.innerHTML=html;

});

}


/* =========================
TASKS
========================= */

function loadTasks(){

fetch(`/wp-json/shtr/v1/tasks?project_id=${projectId}`)
.then(res=>res.json())
.then(res=>{

Object.values(columns).forEach(col=>col.innerHTML="");

res.data.forEach(task=>renderTask(task));

});

}


function renderTask(task){

const column=columns[task.status];
if(!column) return;

const card=document.createElement("div");

card.className="kanban-task";
card.draggable=true;
card.dataset.id=task.id;

let avatarHTML="";

if(task.assignee_avatar){
avatarHTML=`<img class="task-avatar" src="${task.assignee_avatar}">`;
}

card.innerHTML=`
<div class="task-title">${task.title}</div>
<div class="task-desc">${task.description ?? ""}</div>
${avatarHTML}
`;

card.addEventListener("click",()=>{

editingTask=task;

modalTitle.value=task.title;
modalDesc.value=task.description ?? "";
modalPriority.value=task.priority ?? "medium";
modalDue.value=task.due_date ?? "";

if(modalAssignee){
modalAssignee.value=task.assignee_id ?? "";
}

modal.style.display="flex";

loadUsers();

loadComments(task.id);

});

card.addEventListener("dragstart",e=>{
e.dataTransfer.setData("taskId",task.id);
});

column.appendChild(card);

}


/* =========================
DRAG DROP
========================= */

document.querySelectorAll(".kanban-tasks").forEach(column=>{

column.addEventListener("dragover",e=>e.preventDefault());

column.addEventListener("drop",e=>{

e.preventDefault();

const taskId=e.dataTransfer.getData("taskId");
const newStatus=column.parentElement.dataset.status;

updateTaskStatus(taskId,newStatus);

});

});


function updateTaskStatus(taskId,status){

fetch(`/wp-json/shtr/v1/tasks/${taskId}`,{
method:"PUT",
headers:{"Content-Type":"application/json"},
body:JSON.stringify({status})
})
.then(()=>{

socket.send(JSON.stringify({
type:"status_changed",
task_id:taskId,
status:status,
project_id:projectId
}));

socket.send(JSON.stringify({
type:"activity",
project_id:projectId,
text:`${SHTR.display_name} moved a task to ${status}`
}));

loadTasks();

});

}


/* =========================
SAVE TASK
========================= */

saveBtn.addEventListener("click",()=>{

const payload={
project_id:projectId,
title:modalTitle.value,
description:modalDesc.value,
priority:modalPriority.value,
due_date:modalDue.value,
assignee_id: modalAssignee ? modalAssignee.value : null
};

if(editingTask){

fetch(`/wp-json/shtr/v1/tasks/${editingTask.id}`,{
method:"PUT",
headers:{"Content-Type":"application/json"},
body:JSON.stringify(payload)
})
.then(()=>{

socket.send(JSON.stringify({
type:"task_updated",
task_id:editingTask.id,
project_id:projectId
}));

if(payload.assignee_id){

socket.send(JSON.stringify({
type:"task_assigned",
task_id:editingTask.id,
project_id:projectId
}));

socket.send(JSON.stringify({
type:"activity",
project_id:projectId,
text:`${SHTR.display_name} assigned a user to task`
}));

}

modal.style.display="none";
editingTask=null;
loadTasks();

});

}else{

fetch(`/wp-json/shtr/v1/tasks`,{
method:"POST",
headers:{"Content-Type":"application/json"},
body:JSON.stringify(payload)
})
.then(()=>{

socket.send(JSON.stringify({
type:"task_created",
project_id:projectId
}));

socket.send(JSON.stringify({
type:"activity",
project_id:projectId,
text:`${SHTR.display_name} created a new task`
}));

modal.style.display="none";
loadTasks();

});

}

});


document.querySelector(".task-modal-close").addEventListener("click",()=>{
modal.style.display="none";
});


loadTasks();

});


function showMentionToast(data){

const toast=document.createElement("div");

toast.className="mention-toast";

toast.innerHTML=`
<strong>${data.from}</strong> mentioned you in a task
`;

document.body.appendChild(toast);

setTimeout(()=>{
toast.classList.add("show");
},100);

setTimeout(()=>{
toast.remove();
},4000);

}


function addActivity(text){

const stream=document.getElementById("activity-stream");

if(!stream) return;

const item=document.createElement("div");

item.className="activity-item";

item.innerHTML=`
<div>${text}</div>
<div class="activity-time">just now</div>
`;

stream.prepend(item);

}
