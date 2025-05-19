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
        position: fixed;
        right: 0;
        bottom: 0;
        z-index: 2;
    }

    .chat-input {
        display: flex;
        width: 23rem;
        /* position: sticky; */
        /* bottom: 0; */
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

    .chat-icon {
        cursor: pointer;
    }
</style>
<div class="container-fluid" style="margin: 6rem 0rem 0rem 5rem;height:100%">
    <div class="row" id="card-masonry">
        <div class="col-sm-12">
            <div class="component-box">
                <div class="pmd-card pmd-z-depth pmd-card-custom-view">
                    <div class="card-header">
                        <div class="card-title pmd-card-title">
                            <div class="col-sm-12 col-md-6">
                                <h2 class="pmd-card-title-text">
                                    Class <?php echo $class ?>th Students
                                </h2>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Profile Pic</th>
                                        <th>Name</th>
                                        <th>Class</th>
                                        <th>Section</th>
                                        <th>Chat</th>
                                    </tr>
                                </thead>
                                <tbody id="table_body">
                                    <?php
                                    $i = 0;
                                    foreach ($students as $student) :
                                        $i++;
                                    ?>
                                        <tr id="<?php echo $student['id']; ?>">
                                            <th scope="row"><?php echo $i; ?></th>
                                            <td class="td-user-img">
                                                <div class="user-img" style="background-image:url('http://localhost:8080/PHP/CodeIgniter/Institute//assets/uploads/student/<?php echo $student['image']; ?>')"></div>
                                            </td>
                                            <td class="student_name"><?php echo $student['name']; ?></td>
                                            <td><?php echo $student['class']; ?></td>
                                            <td><?php echo $student['section']; ?></td>
                                            <td><a style="position: relative;"><span class="badge"></span><i class="material-icons md pmd-md chat-icon">chat</i></a></td>
                                        </tr>
                                    <?php endforeach; ?>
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
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
    $(document).ready(function() {


        const my_id = <?php echo $this->session->userdata('id'); ?>;
        let student_id, student_name, unreadConvInterval, getNewMessagesInterval;

        getUnreadConversation();

        unreadConvInterval = setInterval(() => {
            getUnreadConversation();
        }, 10000);

        let counter = 0;

        $('.chat-icon').on('click', function() {
            student_id = $(this).parent().parent().parent().attr('id');
            student_name = $(this).parent().parent().parent().find('.student_name').html();
            startChat();
        });

        $('.close_icon').on('click', function() {
            $('#chat_window').hide();
            $('.badge').text('');
            clearInterval(getNewMessagesInterval);
            student_name = null;
            student_id = null;
            $('#username').html('');
        });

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
                    form_data.append('user_id', student_id);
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

        function sendMsg(msg) {
            // stop getting new messages
            clearInterval(getNewMessagesInterval);
            $.ajax({
                url: `<?php echo base_url("teacher/sendMessage") ?>`,
                dataType: 'json',
                method: 'post',
                data: {
                    user_id: student_id,
                    text: msg,
                    type: 'text'
                },
                success: function(res) {
                    if (res.status == 'success') appendMsg(res.data, 'right');
                    else if (res.status == 'error') alert(res.error);
                    // start getting new messages
                    getNewMessagesInterval = setInterval(() => {
                        getNewMessages();
                    }, 5000);
                },
                error: function(err) {
                    console.log(err)
                }
            });
        }

        function addZero(i) {
            return (i < 10) ? i = "0" + i : i;
        }

        function getTime(t) {
            let time = new Date(t * 1000);
            time.setHours(time.getHours());
            let isPM = time.getHours() >= 12;
            let isMidday = time.getHours() == 12;
            return [time.getHours() - (isPM && !isMidday ? 12 : 0), addZero(time.getMinutes())].join(
                ":"
            ) + (isPM ? " pm" : " am");
        }

        function getUnreadConversation() {
            $('#table_body').children('tr').each(function() {

                let thisObj = $(this);
                if (thisObj.attr('id') !== student_id)
                    $.ajax({
                        url: `<?php echo base_url("teacher/getUnreadConversation") ?>`,
                        dataType: 'json',
                        data: {
                            user_id: thisObj.attr('id'),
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

        function getUserChat() {
            $.ajax({
                url: `<?php echo base_url("teacher/getConversation") ?>`,
                dataType: 'json',
                data: {
                    user_id: student_id,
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

        function getNewMessages() {
            let last_id = $('.chat-zone').children('div:last-child').attr('id');
            $.ajax({
                url: `<?php echo base_url("teacher/getNewMessages") ?>`,
                dataType: 'json',
                data: {
                    user_id: student_id,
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

        function startChat() {
            $('#username').html(student_name);
            $('.chat_window').show();

            const user_id = $(this).closest('tr').attr('id');
            const username = $(this).closest('tr').children('.student_name').html();

            $('.chat-input').attr('id', user_id);
            $('.chat-zone').empty();
            $(".chat-zone").append(`
                    <div id="dropFiles" class="dropFiles">
                        Drag and drop File Here.
                    </div>`);

            $('.chat-icon').prev().text('');

            clearInterval(getNewMessagesInterval);
            getUserChat();

            getNewMessagesInterval = setInterval(() => {
                getNewMessages();
            }, 5000);
        };

        $('#send_msg').on('click', () => {
            let msg = $('#msg').val().trim();
            if (msg.length > 0 && student_id) {
                getNewMessages();
                sendMsg(msg);
            }
            $('#msg').val('');
            $(".chat-zone").animate({
                scrollTop: $('.chat-zone').prop("scrollHeight")
            }, 1000);
        });

        $('#msg').on('keypress', e => {
            if (e.keyCode === 13) {
                let msg = $('#msg').val().trim();
                if (msg.length > 0 && student_id) {
                    getNewMessages();
                    sendMsg(msg);
                }
                $('#msg').val('');
                $(".chat-zone").animate({
                    scrollTop: $('.chat-zone').prop("scrollHeight")
                });
            }
        });
    });
</script>
<script src="https://use.fontawesome.com/e7ea8f443e.js"></script>