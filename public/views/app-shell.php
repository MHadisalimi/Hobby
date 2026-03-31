<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$current_user = wp_get_current_user();
?>

<div class="shtr-app">

    <!-- Top Bar -->
    <div class="shtr-topbar">

        <div class="shtr-project-info">
            <h2>Project Kanban</h2>
        </div>

        <div class="shtr-users">
            <div id="online-users"></div>
        </div>

    </div>


    <!-- Main Layout -->
    <div class="shtr-layout">

        <!-- Kanban Board -->
        <div id="shtr-kanban-board" data-project="<?php echo esc_attr($_GET['project'] ?? 1); ?>">

            <div class="kanban-column" data-status="todo">
                <div class="kanban-column-header">
                    <h3>Todo</h3>
                </div>
                <div class="kanban-tasks"></div>
            </div>


            <div class="kanban-column" data-status="progress">
                <div class="kanban-column-header">
                    <h3>In Progress</h3>
                </div>
                <div class="kanban-tasks"></div>
            </div>


            <div class="kanban-column" data-status="done">
                <div class="kanban-column-header">
                    <h3>Done</h3>
                </div>
                <div class="kanban-tasks"></div>
            </div>

        </div>


        <!-- Activity Panel -->
        <div class="kanban-activity">

            <div class="activity-header">
                <h3>Activity</h3>
            </div>

            <div id="activity-stream"></div>

        </div>

    </div>


    <!-- Task Modal -->
    <div id="task-modal" class="task-modal">

        <div class="task-modal-content">

            <div class="task-modal-header">
                <h3>Task</h3>
                <span class="task-modal-close">&times;</span>
            </div>

            <div class="task-modal-body">

                <input type="text" id="task-title" placeholder="Task title">

                <textarea id="task-desc" placeholder="Description"></textarea>

                <select id="task-priority">
                    <option value="low">Low</option>
                    <option value="medium" selected>Medium</option>
                    <option value="high">High</option>
                </select>

                <input type="date" id="task-due">


                <!-- ✅ NEW: Assignee -->
                <div class="task-field">
                    <label>Assign to</label>
                    <select id="task-assignee">
                        <option value="">Unassigned</option>
                    </select>
                </div>


                <button id="task-save">Save Task</button>

                <hr>

                <!-- Comments -->
                <div class="task-comments">

                    <h4>Comments</h4>

                    <div id="task-comments-list"></div>

                    <textarea id="task-comment-input" placeholder="Write comment..."></textarea>

                    <button id="task-comment-send">Send</button>

                </div>

            </div>

        </div>

    </div>

</div>
