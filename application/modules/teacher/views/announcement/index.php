<style>
    html {
        scroll-behavior: smooth;
    }

    #students_modal {
        min-height: 75vh;
        overflow: scroll;
        display: flex;
    }

    .user-img {
        height: 40px;
        width: 40px;
        border-radius: 50%;
        background-position: center;
        background-size: cover;
    }

    .td-user-img:hover .user-img {
        height: 100px;
        width: 100px;
        border-radius: 50%;
    }

    .right-msg {
        text-align: right;
        margin-right: 15px;
        width: 95%;
        padding: 0;
        margin: 0 auto;
        float: right;
    }

    .left-msg {
        text-align: left;
        margin-left: 15px;
        width: 95%;
        padding: 0;
        margin: 0 auto;
        float: left;
    }

    .right-msg p {
        border-radius: 7px 0 7px 7px;
        background-color: #dcf8c6;
        color: black;
    }

    .left-msg p {
        border-radius: 7px 0 7px 7px;
        background-color: white;
        color: black;
    }

    .left-msg p,
    .right-msg p {
        display: inline-block;
        padding: 6px;
        margin: 0;
        margin-bottom: 7px;
    }

    .chat_window {
        width: 23rem;
        background-color: #dfe0e0;
        transition: width 0.5s;
        display: none;
        border: 4px solid #002147;
    }

    .chat-input {
        position: sticky;
        display: flex;
        bottom: 0;
        width: 23rem;
    }

    .chat-input a {
        background-color: #002147;
        color: white;
        display: flex;
        justify-content: center;
        align-items: center;
        width: 3rem;
        height: 3rem;
    }

    .chat-input input {
        height: 3rem;
        width: 85%
    }

    .chat-zone {
        height: 33rem;
        /* padding-top: 1rem; */
        background-color: #dfe0e0;
        overflow-y: scroll
    }

    .chat-head {
        height: 3rem;
        background-color: #002147;
        color: white;
    }

    #username {
        float: left;
        margin-left: 1.5rem
    }

    .close_icon {
        float: right;
        margin-right: 1rem;
        cursor: pointer;
    }

    .badge {
        background-color: #c1ff00;
        position: absolute;
        top: -24px;
        right: -9px;
        border-radius: 100%;
        height: 20px;
        font-size: 12px;
        width: 20px;
        color: black;
        border: 0.5px solid;
        z-index: 999999;
    }

    /* Scroll-bar CSS */
    /* width */
    ::-webkit-scrollbar {
        width: 10px;
    }

    /* Track */
    ::-webkit-scrollbar-track {
        background: #f1f1f1;
    }

    /* Handle */
    ::-webkit-scrollbar-thumb {
        background: #888;
    }

    /* Handle on hover */
    ::-webkit-scrollbar-thumb:hover {
        background: #555;
    }

    .file {
        position: relative;
        background: #f8f8f8;
        border-radius: 3px;
        overflow: hidden;
        width: 285px;
        border: 1px solid #4caf50;
        margin-top: 2rem;
    }

    .text {
        margin-left: 45px;
        /* font: bold 8pt Verdana; */
        line-height: 36px;
        color: #333;
    }

    .text:before {
        content: "\f15c";
        position: absolute;
        font: 16pt FontAwesome;
        transform: translate(-28px, 7px);
    }

    .text:after {
        content: "";
        position: absolute;
        margin-left: 8px;
        font: 10pt Verdana;
        color: #626262;
        transform: translate(0, 10px);
    }

    .field {
        color: white;
        position: absolute;
        top: 0;
        right: 0;
        width: 50px;
        height: 36px;
        color: #fff;
        background: #4caf50;
        font: 16pt FontAwesome;
        text-align: center;
        line-height: 36px;
        cursor: pointer;
        transition: 0.2s;
    }

    .field:hover {
        background: #43a047;
        color: white;
    }

    .p-image {
        padding: 10px 5px;
        color: #666666;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    .upload-button {
        font-size: 25px;
        color: #002147;
    }

    .file-upload {
        display: none !important;
    }

    .upload-button:hover {
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        color: #999;
    }

    .msg_img {
        display: inline-block;
        padding: 6px;
        margin: 0;
        width: 100%;
        height: 10rem;
        background-position: center;
        background-repeat: no-repeat;
        background-size: cover;
        border-radius: 10px;
    }

    .img_container {
        width: 80%;
        margin: 5px 0px;
        border-radius: 10px;
    }

    .bg-color {
        background-color: #dcf8c6;
    }

    .img_container p {
        margin-bottom: 0;
    }

    .conv_file {
        position: relative;
        background: #f8f8f8;
        border-radius: 3px;
        overflow: hidden;
        width: 80%;
        border: 1px solid #4caf50;
        margin-top: 5px;
    }

    .conv_file .text {
        float: left;
    }

    .conv_file .text:after {
        content: "";
    }

    .dropFiles {
        width: 22.5rem;
        min-height: 36rem;
        height: 36rem;
        border: 5px #002147 dashed;
        text-align: center;
        font-size: 25px;
        padding-top: 35%;
        background-color: #dfe0e0;
        position: absolute;
        z-index: 3;
        display: none;
    }

    .highlightDropArea {
        border: 5px black dashed;
        display: block;
    }
</style>
<div id="content" class="pmd-content content-area dashboard">
    <div class="container-fluid">
        <?php echo $this->session->flashdata('msg'); ?>
        <div class="row" id="card-masonry">
            <div class="col-sm-12">
                <div class="component-box">
                    <div class="pmd-card pmd-z-depth pmd-card-custom-view">
                        <div class="card-header">
                            <div class="card-title pmd-card-title">
                                <div class="col-sm-12 col-md-6">
                                    <h2 class="pmd-card-title-text">
                                        All Announcements
                                    </h2>
                                </div>
                                <div class="col-sm-12 col-md-6 text-right">
                                    <a href="<?php echo base_url("teacher-announcement/add"); ?>" class="btn btn-primary pmd-btn-raised pmd-ripple-effect" style="text-transform: capitalize;">Add New Announcement</a>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table pmd-table">
                                    <thead>
                                        <tr>
                                            <th>Sr.</th>
                                            <th>Title</th>
                                            <th>Class</th>
                                            <th>Section</th>
                                            <th>Details</th>
                                            <th>Status</th>
                                            <th>Read By</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $i = 0;
                                        foreach ($announcements as $announcement) { ?>
                                            <tr data-title="<?php echo $announcement['title']; ?>" data-id="<?php echo $announcement['id']; ?>" data-date="<?php echo dateFormat('standardTime', $announcement['time']); ?>" data-image="<?php echo base_url(S_ANNOUNCEMENT_PATH . 'images/' . $announcement['img']); ?>" data-status="<?php echo $announcement['publish'] == 1 ? "Published" : 'Not Published'; ?>">
                                                <td><?php echo $i + 1; ?></td>
                                                <td><?php echo $announcement['title']; ?></td>
                                                <td><?php echo $announcement['class']; ?></td>
                                                <td><?php echo $announcement['section']; ?></td>
                                                <td>
                                                    <button class="btn" style="background-color: #03a9f4;" data-target="#center-dialog" data-toggle="modal" onclick="updateModal(this.parentNode.parentNode)">Show Details
                                                    </button>
                                                </td>
                                                <td>
                                                    <span style="text-transform: capitalize;"><?php echo $announcement['publish'] == 1 ? "Published" : 'Not Published'; ?></span>
                                                </td>
                                                <td>
                                                    <a class="btn btn-warning" style="text-decoration: none;text-transform:capitalize" href="#" onclick="showUsers(<?php echo $announcement['id']; ?>);">
                                                        <?php echo $this->teacher->getAnnouncementViews($announcement['id']) ?> Students
                                                    </a>
                                                </td>
                                                <td>
                                                    <a href="<?php echo base_url("teacher-announcement/edit/" . $announcement['id']); ?>" class="btn btn-sm pmd-btn-flat pmd-btn-fab pmd-ripple-effect">
                                                        <i class="material-icons md-dark pmd-sm">mode_edit</i>
                                                    </a> /
                                                    <a href="<?php echo base_url("teacher-announcement/delete/" . $announcement['id']) ?>" class="btn btn-sm pmd-btn-flat pmd-btn-fab pmd-ripple-effect">
                                                        <i class="material-icons md-dark pmd-sm">delete_forever</i>
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php
                                            $i++;
                                        } ?>
                                    </tbody>
                                </table>
                                <?php echo $pagination; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div tabindex="-1" class="modal fade" id="center-dialog" style="display: none;" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button aria-hidden="true" data-dismiss="modal" class="close" type="button">×</button>
                <div class="media-body media-middle">
                    <h3 class="pmd-card-title-text" id="modal-title">Title</h3>
                </div>
            </div>
            <div class="pmd-modal-media">
                <img class="img-responsive" style="width: 100%;" id="modal-image" src="http://propeller.in/assets/images/profile-pic.png" alt="image" />
            </div>
            <div style="overflow: scroll;" class="modal-body">
                <div class="row">
                    <div class="col-md-6">
                        <h2>Status</h2>
                        <p id="modal-status"></p>
                    </div>
                    <div class="col-md-6">
                        <h2>Published Date</h2>
                        <p id="modal-date"></p>
                    </div>

                    <div class="col-12">
                        <center>
                            <button style="margin-top: 2rem;" type="button" id="modal-description-button" class="btn btn-primary pmd-ripple-effect pmd-btn-raised" onclick="fetchDescription()">
                                Fetch Description
                            </button>
                        </center>
                        <div id="modal-description" style="padding:2rem;">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="usersModal" role="dialog">
    <div class="modal-dialog modal-lg" style="width:95%">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Students</h4>
            </div>
            <div class="modal-body" id="students_modal">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Profile Pic</th>
                            <th>Name</th>
                            <th>Roll No</th>
                            <th>Time</th>
                            <th>Chat</th>
                        </tr>
                    </thead>
                    <tbody id="table_body">
                    </tbody>
                </table>
                <!-- chat box -->
                <div id="chat_window" class="chat_window">
                    <div class="chat-head">
                        <div style="padding-top: 10px;">
                            <span id="username"></span>
                            <span class="material-icons close_icon">
                                close
                            </span>
                        </div>
                    </div>
                    <div class="chat-zone">
                        <div id="dropFiles" class="dropFiles">
                            Drag and drop File Here.
                        </div>
                    </div>
                    <div class="chat-input" id="">
                        <input type="text" id="msg" class="form-control" placeholder="Type your message">
                        <div class="p-image">
                            <i class="fa fa-file upload-button"></i>
                            <input class="file-upload" type="file" id="chat_file" accept="*" multiple="multiple">
                        </div>
                        <a href="#" id="send_msg"><span class="material-icons">send</span></a>
                    </div>
                </div>
                <!-- chat box end -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
</div>

<script type="text/javascript">
    const my_id = <?php echo $this->session->userdata('id'); ?>;
    let announcement_id, getNewMessagesInterval, unreadConvInterval;


    let counter = 0;

    $("#chat_window").bind('dragenter', function(ev) {
        // Entering drop area. Highlight area
        counter++;
        $("#dropFiles").addClass("highlightDropArea");
    });

    $("#chat_window").bind('dragleave', function(ev) {
        // Going out of drop area. Remove Highlight
        counter--;
        if (counter === 0)
            $("#dropFiles").removeClass("highlightDropArea");

    });

    $("#chat_window").on('dragover', function(ev) {
        ev.preventDefault();
    });

    $("#chat_window").on('drop', function(ev) {
        $("#dropFiles").removeClass("highlightDropArea");
        // Dropping files
        ev.preventDefault();
        ev.stopPropagation();
        // Clear previous messages
        if (ev.originalEvent.dataTransfer) {
            if (ev.originalEvent.dataTransfer.files.length) {

                let droppedFiles = ev.originalEvent.dataTransfer.files;

                for (let i = 0; i < droppedFiles.length; i++) {
                    sendMediaMsg(droppedFiles[i]);
                }

                $(".chat-zone").animate({
                    scrollTop: $('.chat-zone').prop("scrollHeight")
                }, 1000);
            }
        }
    });


    $(".upload-button").on('click', function() {
        $("#chat_file").click();
    });

    $("#chat_file").on('change', function() {
        let files = $("#chat_file")[0].files;

        for (let i = 0; i < files.length; i++) {
            sendMediaMsg(files[i]);
        }

        $(".chat-zone").animate({
            scrollTop: $('.chat-zone').prop("scrollHeight")
        }, 1000);
    });


    function isImage(filename) {
        let ext = getExtension(filename);
        switch (ext.toLowerCase()) {
            case 'jpg':
            case 'jpeg':
            case 'png':
                return true;
        }
        return false;
    }

    function getExtension(filename) {
        let parts = filename.split('.');
        return parts[parts.length - 1];
    }

    let sendMediaMsg = function(input) {

        if (input) {

            clearInterval(getNewMessagesInterval);

            let reader = new FileReader();
            reader.onload = function(e) {

                let form_data = new FormData();

                form_data.append('file', input);
                form_data.append('user_id', $('.chat-input').attr('id'));
                form_data.append('announcement_id', announcement_id);
                form_data.append('type', (isImage(input.name) ? 'image' : 'file'));

                $.ajax({
                    url: "<?php echo base_url("teacher/sendMessage") ?>",
                    method: "POST",
                    processData: false,
                    contentType: false,
                    cache: false,
                    data: form_data,
                    dataType: "json",
                    async: true,
                    success: function(res) {
                        if (res.status == 'success') appendMsg(res.data, 'right');
                        else if (res.status == 'error') alert(res.error);
                        // start getting new messages
                        getNewMessagesInterval = setInterval(() => {
                            getNewMessages();
                        }, 5000);
                    }
                });

            }
            reader.readAsDataURL(input);
        }
    }

    function sendMsg(user_id, msg) {
        $.ajax({
            url: `<?php echo base_url("teacher/sendMessage") ?>`,
            dataType: 'json',
            method: 'post',
            data: {
                user_id: user_id,
                announcement_id: announcement_id,
                text: msg
            },
            success: function(res) {
                if (res.status == 'success') appendMsg(res.data, 'right');
                else if (res.status == 'error') alert(res.error);
            },
            error: function(err) {
                console.log(err)
            }
        });
    }

    $('.close_icon').on('click', function() {
        $('#chat_window').hide();
        clearInterval(getNewMessagesInterval);
    });

    $('#usersModal').on('hidden.bs.modal', function() {
        clearInterval(getNewMessagesInterval);
        clearInterval(unreadConvInterval);
    });

    function getUnreadConversation() {
        $('#table_body').children('tr').each(function() {
            let thisObj = $(this);
            $.ajax({
                url: `<?php echo base_url("teacher/getUnreadConversation") ?>`,
                dataType: 'json',
                data: {
                    user_id: thisObj.attr('id'),
                    announcement_id: announcement_id
                },
                success: function(res) {
                    if (res.status == 'success') showUnreadCount(thisObj, res.data);
                },
                error: function(err) {
                    console.log(err)
                }
            });
        });
    }

    function showUnreadCount(thisObj, count) {
        if (count)
            thisObj.find('.badge').text(count);
        else
            thisObj.find('.badge').text('');
    }

    function updateModal(elem) {
        elem = elem.dataset;
        $('#modal-title').text(elem.title);
        $('#modal-image').attr('src', elem.image).attr('alt', elem.title);
        $('#modal-date').text(elem.date);
        $('#modal-status').text(elem.status);
        $('#modal-description-button').attr('onclick', `fetchDescription(${elem.id})`);
        $('#modal-description-button').show();
        $('#modal-description').empty();
    }

    function fetchDescription(id) {
        $.ajax({
            url: `<?php echo base_url("teacher-announcement/fetchDescription/") ?>${id}`,
            dataType: 'json',
            success: function(res) {
                $('#modal-description-button').hide();
                $('#modal-description').append('<hr style="margin:0;border: 1px solid black;margin:2rem 0rem">');
                $('#modal-description').append(res);
            }
        });
    }

    function showUsers(id) {
        announcement_id = id
        $.ajax({
            url: `<?php echo base_url("teacher-announcement/getAnnouncementStats/") ?>${id}`,
            dataType: 'json',
            success: function(res) {
                if (res.status == 'success') showUsersModal(res.data);
                else if (res.status == 'error') alert(res.msg);
            }
        });
    }

    function addZero(i) {
        return (i < 10) ? i = "0" + i : i;
    }

    function getTime(t) {
        let time = new Date(t * 1000);
        time.setHours(time.getHours());
        var isPM = time.getHours() >= 12;
        var isMidday = time.getHours() == 12;
        return [time.getHours() - (isPM && !isMidday ? 12 : 0), addZero(time.getMinutes())].join(
            ":"
        ) + (isPM ? " pm" : " am");
    }

    function getFullTime(t) {
        let time = new Date(t * 1000);
        time.setHours(time.getHours());
        var isPM = time.getHours() >= 12;
        var isMidday = time.getHours() == 12;
        return [time.getDate(), time.getHours() - (isPM && !isMidday ? 12 : 0), addZero(time.getMinutes())].join(
            ":"
        ) + (isPM ? " pm" : " am");
    }

    function getUserRow(user, i) {
        return `
        <tr id="${user.user_id}">
            <th scope="row">${i}</th>
            <td class="td-user-img"><div class="user-img" style="background-image:url('<?php echo base_url(); ?>/assets/uploads/student/${user.image}')"></div></td>
            <td class="student_name">${user.name}</td>
            <td>${user.roll_no}</td>
            <td>${user.time}</td>
            <td><a style="position: relative;" href="#chat_window"><span class="badge"></span><i class="material-icons md pmd-md chat-icon">chat</i></a></td>
        </tr>`;
    }

    function showUsersModal(users) {
        $('#table_body').empty();
        $('.chat_window').hide();
        $('#usersModal').modal();
        let i = 1;
        users.forEach(user => {
            $('#table_body').append(getUserRow(user, i));
            i++;
        });
        getUnreadConversation();
        unreadConvInterval = setInterval(() => {
            getUnreadConversation();
        }, 10000);
    }

    function getUserChat(user_id) {
        $.ajax({
            url: `<?php echo base_url("teacher/getConversation") ?>`,
            dataType: 'json',
            data: {
                user_id: user_id,
                announcement_id: announcement_id
            },
            success: function(res) {
                if (res.status == 'success') showUserChat(res.data);
                else if (res.status == 'error') alert(res.msg);
            },
            error: function(err) {
                console.log(err)
            }
        });
    }

    function getNewMessages(user_id) {
        let last_id = $('.chat-zone').children('div:last-child').attr('id');
        $.ajax({
            url: `<?php echo base_url("teacher/getNewMessages") ?>`,
            dataType: 'json',
            data: {
                user_id: user_id,
                announcement_id: announcement_id,
                last_id: (last_id) ? last_id : 0
            },
            success: function(res) {
                if (res.status == 'success') {
                    res.data.forEach(msg => {
                        if (msg.from == my_id)
                            appendMsg(msg, 'right');
                        else
                            appendMsg(msg);
                    });
                    $(".chat-zone").animate({
                        scrollTop: $('.chat-zone').prop("scrollHeight")
                    }, 1000);
                }
            },
            error: function(err) {
                console.log(err)
            }
        });
    }

    function showUserChat(data) {
        data.forEach(msg => {
            if (msg.from == my_id)
                appendMsg(msg, 'right');
            else
                appendMsg(msg);
        });
        $(".chat-zone").animate({
            scrollTop: $('.chat-zone').prop("scrollHeight")
        }, 1000);
    }

    function appendMsg(msg, float = 'left') {

        switch (msg.type) {
            case 'text': {
                $('.chat-zone').append(`
                        <div id="${msg.id}" class="${float}-msg">
                            <p class="shadow">${msg.text}
                                <i>${getTime(msg.time)}</i>
                            </p>
                        </div>`);
                break;
            }
            case 'image': {
                $('.chat-zone').append(`
                        <div id="${msg.id}" class="${float}-msg img_container ${(float == 'right' ? 'bg-color' : '')}">
                        <a target="_blank" href="<?php echo base_url() ?>assets/uploads/conversations/images/${msg.file}">
                            <div class="msg_img" style="background-image:url('<?php echo base_url() ?>assets/uploads/conversations/images/${msg.file}')"></div>
                        </a>
                            <p>${getTime(msg.time)}</p>
                        </div>`);
                break;
            }
            case 'file': {
                $('.chat-zone').append(`
                        <div id="${msg.id}" class="${float}-msg">
                        <div class="conv_file" style="float:${float}">
                            <a class="field" href="<?php echo base_url(); ?>assets/uploads/conversations/files/${msg.file}" download>&#xf019;</a>
                            <div class="text">${msg.file}</div>
                        </div>
                        <p class="shadow">
                            <i>${getTime(msg.time)}</i>
                        </p>
                        </div>`);
                break;
            }
        }
    }

    $(document).on('click', '.chat-icon', function() {
        $('.chat_window').show();
        const user_id = $(this).closest('tr').attr('id');
        const username = $(this).closest('tr').children('.student_name').html();
        $('#username').text(username);
        $('.chat-input').attr('id', user_id);
        $('.chat-zone').empty();
        $(".chat-zone").append(`
                    <div id="dropFiles" class="dropFiles">
                        Drag and drop File Here.
                    </div>`);
        $(this).prev().text('');
        clearInterval(getNewMessagesInterval);
        getUserChat(user_id, username);
        getNewMessagesInterval = setInterval(function() {
            getNewMessages(user_id);
        }, 3000);
    });

    $('#send_msg').on('click', () => {
        let user_id = $('#send_msg').parent().attr('id');
        let msg = $('#msg').val().trim();
        if (msg.length > 0 && user_id.length > 0) {
            getNewMessages(user_id);
            sendMsg(user_id, msg);
        }
        $('#msg').val('');
        $(".chat-zone").animate({
            scrollTop: $('.chat-zone').prop("scrollHeight")
        }, 1000);
    });

    $('#msg').on('keypress', e => {
        if (e.keyCode === 13) {
            let user_id = $('#send_msg').parent().attr('id');
            let msg = $('#msg').val().trim();
            if (msg.length > 0 && user_id.length > 0) {
                getNewMessages(user_id);
                sendMsg(user_id, msg);
            }
            $('#msg').val('');
            $(".chat-zone").animate({
                scrollTop: $('.chat-zone').prop("scrollHeight")
            }, 1000);
        }
    });
</script>
<script src="https://use.fontawesome.com/e7ea8f443e.js"></script>