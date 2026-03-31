<div class="kanban-presence">

    <strong>Online:</strong>

    <div id="online-users"></div>

</div>


<div id="shtr-kanban-board" data-project="1">

    <div class="kanban-columns">

        <!-- TODO -->

        <div class="kanban-column" data-status="todo">

            <h3>Todo</h3>

            <div class="kanban-tasks"></div>

        </div>

        <!-- IN PROGRESS -->

        <div class="kanban-column" data-status="progress">

            <h3>In Progress</h3>

            <div class="kanban-tasks"></div>

        </div>

        <!-- DONE -->

        <div class="kanban-column" data-status="done">

            <h3>Done</h3>

            <div class="kanban-tasks"></div>

        </div>

    </div>

</div>


<!-- =========================
     TASK MODAL
========================= -->

<div id="task-modal" class="task-modal">

    <div class="task-modal-content">

        <span class="task-modal-close">&times;</span>

        <h2>Task</h2>

        <!-- TITLE -->

        <input
            type="text"
            id="task-title"
            placeholder="Task title"
        >

        <!-- DESCRIPTION -->

        <textarea
            id="task-desc"
            placeholder="Task description"
        ></textarea>

        <!-- PRIORITY -->

        <select id="task-priority">

            <option value="low">Low</option>

            <option value="medium">Medium</option>

            <option value="high">High</option>

        </select>

        <!-- DUE DATE -->

        <input
            type="date"
            id="task-due"
        >

        <!-- =========================
             ACTIVITY LOG
        ========================= -->

        <div id="task-activity">

            <h3>Activity</h3>

            <div id="task-activity-list">

                <!-- activity items will load here -->

            </div>

        </div>


        <!-- =========================
             COMMENTS
        ========================= -->

        <div id="task-comments">

            <h3>Comments</h3>

            <div id="task-comments-list"></div>

            <div id="typing-indicator"></div>

            <textarea
                id="task-comment-input"
                placeholder="Write a comment..."
            ></textarea>

            <button id="task-comment-send">

                Add Comment

            </button>

        </div>


        <!-- SAVE BUTTON -->

        <button id="task-save">

            Save Task

        </button>

    </div>

</div>
