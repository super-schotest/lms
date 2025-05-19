<?php
if (!$comments_title)
    $comments_title = 'Comments';

if (!$main_button_name)
    $main_button_name = 'Add Reply';
?>

<div class="ui threaded comments" id="comments_box">
    <h3 class="ui dividing header"><?php echo $comments_title; ?></h3>
    <div id="reply_box" class="ui reply form">
        <div class="field">
            <textarea id="reply_input"></textarea>
        </div>
        <div id="reply_btn" class="ui blue labeled submit icon button">
            <i class="fa fa-pencil-square-o" aria-hidden="true"></i> <?php echo $main_button_name; ?>
        </div>
    </div>
    <?php
    $comments = $this->Comments->getComments(uri_string());
    foreach ($comments as $comment) :
        $sub_comments = $this->Comments->getSubComments($comment['id']);
    ?>
        <div class="comment" id="<?php echo $comment['id'] ?>">
            <a class="avatar">
                <img src="<?php echo $this->Comments->userImage($comment['user_id']); ?>">
            </a>
            <div class="content">
                <a class="author"><?php echo $this->Comments->userData($comment['user_id'])['name'] ?></a>
                <div class="metadata">
                    <span class="date"><?php
                                        $db_time = strtotime($comment['time']);
                                        $diff = date('j') - date('j', $db_time);
                                        if ($diff == 0)
                                            echo 'Today ' . date('g:i A', $db_time);
                                        elseif ($diff == 1)
                                            echo 'Yesterday ' . date('g:i A', $db_time);
                                        else
                                            echo date('g:i A', $db_time) . ' ' . date('j M', $db_time) . ' ';
                                        ?></span>
                </div>
                <div class="text">
                    <?php echo $comment['comment'] ?>
                </div>
                <div class="actions">
                    <a class="reply main_reply show_hide_comments_reply">
                        <i class="fa fa-reply" aria-hidden="true"></i>
                        Reply</a>
                    <a class="like_btn">
                        <i class="fa <?php echo ($this->Comments->getUserLikeStatus($comment['id'], 'main')) ? 'fa-thumbs-up' : 'fa-thumbs-o-up'; ?>" aria-hidden="true"></i>
                        Like
                    </a>
                    <a class="report">
                        <i class="fa <?php echo ($this->Comments->getUserReportStatus($comment['id'], 'main')) ? 'fa-flag' : 'fa-flag-o'; ?>" aria-hidden="true"></i>
                        Report
                    </a>
                    <?php if ($sub_comments) : ?>
                        <a class="show_hide_comments" style="float:right">
                            <i class="fa fa-angle-down" aria-hidden="true"></i>
                            <span>Show</span>
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <?php if ($sub_comments) : ?>
                <div class="comments" style="display: none;">
                    <?php foreach ($sub_comments as $sub_comment) : ?>
                        <div class="comment" id="<?php echo $sub_comment['id'] ?>">
                            <a class="avatar">
                                <img src="<?php echo $this->Comments->userImage($comment['user_id']); ?>">
                            </a>
                            <div class="content">
                                <a class="author"><?php echo $this->Comments->userData($sub_comment['user_id'])['name'] ?></a>
                                <div class="metadata">
                                    <span class="date"><?php
                                                        $db_time = strtotime($sub_comment['time']);
                                                        $diff = date('j') - date('j', $db_time);
                                                        if ($diff == 0)
                                                            echo 'Today ' . date('g:i A', $db_time);
                                                        elseif ($diff == 1)
                                                            echo 'Yesterday ' . date('g:i A', $db_time);
                                                        else
                                                            echo date('g:i A', $db_time) . ' ' . date('j M', $db_time) . ' ';
                                                        ?></span>
                                </div>
                                <div class="text">
                                    <?php echo $sub_comment['comment'] ?>
                                </div>
                                <div class="actions">
                                    <a class="reply sub_reply">
                                        <i class="fa fa-reply" aria-hidden="true"></i>
                                        Reply</a>
                                    <a class="sub_like_btn">
                                        <i class="fa <?php echo ($this->Comments->getUserLikeStatus($sub_comment['id'], 'sub')) ? 'fa-thumbs-up' : 'fa-thumbs-o-up'; ?>" aria-hidden="true"></i>
                                        Like
                                    </a>
                                    <a class="sub_report">
                                        <i class="fa <?php echo ($this->Comments->getUserReportStatus($sub_comment['id'], 'sub')) ? 'fa-flag' : 'fa-flag-o'; ?>" aria-hidden="true"></i>
                                        Report
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</div>