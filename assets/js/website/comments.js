$(document).ready(function () {
  $("#reply_btn").on("click", function () {
    postComment();
  });

  $("#reply_input").on("keypress", function (e) {
    if (e.which == 13) {
      postComment();
    }
  });

  $(document).on("click", ".sub_reply_btn", function () {
    let comment = $(this).prev().children("textarea").val();
    comment = comment.trim();
    if (comment != "") {
      postSubComment(comment, $(this));
    } else {
      $(this).prev().find("textarea").focus();
    }
  });

  $(document).on("keypress", ".sub_reply_input", function (e) {
    if (e.which == 13) {
      let comment = $(this).val();
      comment = comment.trim();
      if (comment != "") {
        postSubComment(comment, $(this).parent());
      } else {
        $(this).focus();
      }
    }
  });

  $(document).on("click", ".main_reply", function () {
    let parent = $(this).parent().parent().parent();
    if (parent.children(".comments").children(".reply.form").length == 0) {
      if (parent.children(".comments").length > 0) {
        parent.children(".comments").prepend(commentInput());
      } else {
        parent.append(`<div class="comments">` + commentInput() + `</div>`);
      }
      setTimeout(function () {
        parent.find("textarea").focus();
      }, 100);
    } else {
      parent.children(".comments").children(".reply.form").remove();
    }
  });

  $(document).on("click", ".sub_reply", function () {
    let parent = $(this).closest(".comments");

    if (parent.children(".ui.reply.form").length == 0) {
      parent.prepend(commentInput());
      parent.children(".ui.reply.form").find("textarea").focus();
    } else {
      parent.children(".ui.reply.form").find("textarea").focus();
    }
  });

  $(document).on("click", ".show_hide_comments", function () {
    $(this).parent().parent().next().slideToggle();
    $(this).children("i").toggleClass("fa fa-angle-down");
    $(this).children("i").toggleClass("fa fa-angle-up");

    if ($(this).children("span").text() == "Show")
      $(this).children("span").text("Hide");
    else $(this).children("span").text("Show");
  });

  $(document).on("click", ".show_hide_comments_reply", function () {
    $(this).parent().parent().next().slideDown();
    const show_hide = $(this).siblings(".show_hide_comments");
    show_hide.children("i").toggleClass("fa fa-angle-down");
    show_hide.children("i").toggleClass("fa fa-angle-up");
    if (show_hide.children("span").text() == "Show")
      show_hide.children("span").text("Hide");
  });

  $(document).on("click", ".like_btn", function () {
    let id = $(this).closest(".comment").attr("id");

    if ($(this).children("i.fa-thumbs-up").length == 0)
      likeCommentAjax("main", id, $(this));
    else unlikeCommentAjax("main", id, $(this));
  });

  $(document).on("click", ".sub_like_btn", function () {
    let id = $(this).closest(".comment").attr("id");

    if ($(this).children("i.fa-thumbs-up").length == 0)
      likeCommentAjax("sub", id, $(this));
    else unlikeCommentAjax("sub", id, $(this));
  });

  $(document).on("click", ".report", function () {
    let id = $(this).closest(".comment").attr("id");

    if ($(this).children("i.fa-flag").length == 0)
      reportCommentAjax("main", id, $(this));
    else alert("Already Reporded");
  });

  $(document).on("click", ".sub_report", function () {
    let id = $(this).closest(".comment").attr("id");

    if ($(this).children("i.fa-flag").length == 0)
      reportCommentAjax("sub", id, $(this));
    else alert("Already Reporded");
  });

  function mainCommentDiv(comment,data) {
    return `<div class="comment" id="${data.id}">
            <a class="avatar">
                <img src="${data.user_img}">
            </a>
            <div class="content">
                <a class="author">${data.name}</a>
                <div class="metadata">
                    <span class="date">${data.time}</span>
                </div>
                <div class="text">
                    ${comment}
                </div>
                <div class="actions">
                    <a class="reply main_reply">
                    <i class="fa fa-reply" aria-hidden="true"></i>
                    Reply</a>
                    <a class="like_btn">
                        <i class="fa fa-thumbs-o-up" aria-hidden="true"></i>
                        Like
                    </a>
                    <a class="report">
                        <i class="fa fa-flag-o" aria-hidden="true"></i>
                        Report
                    </a>
                </div>
            </div>
        </div>`;
  }

  function subCommentDiv(comment, data) {
    return `<div class="comment" id="${data.id}">
            <a class="avatar">
                <img src="${data.user_img}">
            </a>
            <div class="content">
                <a class="author">${data.name}</a>
                <div class="metadata">
                    <span class="date">${data.time}</span>
                </div>
                <div class="text">
                ${comment}
                </div>
                <div class="actions">
                    <a class="reply sub_reply">
                    <i class="fa fa-reply" aria-hidden="true"></i>
                    Reply</a>
                    <a class="sub_like_btn">
                        <i class="fa fa-thumbs-o-up" aria-hidden="true"></i>
                        Like
                    </a>
                    <a class="sub_report">
                        <i class="fa fa-flag-o" aria-hidden="true"></i>
                        Report
                    </a>
                </div>
            </div>
        </div>`;
  }

  function commentInput() {
    return `<div class="ui reply form">
                            <div class="field">
                                <textarea class="sub_reply_input"></textarea>
                            </div>
                            <div class="ui primary submit labeled icon button sub_reply_btn">
                                 <i class="fa fa-pencil-square-o" aria-hidden="true"></i>  Add Reply
                            </div>
                        </div>`;
  }

  function postComment() {
    var comment = $("#reply_input").val();
    comment = comment.trim();
    if (comment != "") {
      $.ajax({
        url: "https://schotest.com/api/comments/post",
        type: "POST",
        data: {
          comment: comment,
          page_id: page_id,
        },
        dataType: "json",
        success: function (data) {
          if (data.response == "success") {
             console.log(data);
            $(
              mainCommentDiv(comment,data)
            ).insertAfter("#reply_box");
            $("#reply_input").val("");
          } else if (data.response == "error") {
            alert(data.msg);
          } else {
            console.log(data);
          }
        },
        error: function (error) {
          alert(`Error ${error}`);
        },
      });
    } else {
      $("#reply_input").focus();
    }
  }

  function postSubComment(comment, thisObj) {
    $.ajax({
      url: "https://schotest.com/api/sub_comments/post",
      type: "POST",
      data: {
        comment: comment,
        parent_id: thisObj.parent().parent().parent().attr("id"),
      },
      dataType: "json",
      success: function (data) {
        if (data.response == "success") {
          if (
            thisObj
              .closest(".comment")
              .find(".actions")
              .eq(0)
              .children(".show_hide_comments").length == 0
          ) {
            thisObj
              .closest(".comment")
              .find(".actions")
              .eq(0)
              .append(
                ' <a class="show_hide_comments" style="float:right"><i class="fa fa-angle-up" aria-hidden="true"></i><span>Hide</span></a>'
              );
          }

          thisObj
            .parent()
            .parent()
            .prepend(subCommentDiv(comment, data));

          thisObj.parent().remove();
        } else if (data.response == "error") {
          alert(data.msg);
        } else {
          console.log(data);
        }
      },
      error: function (error) {
        alert(`Error ${error}`);
      },
    });
  }

  function likeCommentAjax(type, id, thisObj) {
    $.ajax({
      url: "https://schotest.com/api/comments/like",
      type: "POST",
      data: {
        comment_id: id,
        type: type,
      },
      dataType: "json",
      success: function (data) {
        if (data.response == "success") {
          thisObj.children("i").removeClass("fa-thumbs-o-up");
          thisObj.children("i").addClass("fa-thumbs-up");
          if ($(this).children("span").text() == "Like")
            $(this).children("span").text("Unlike");
        } else if (data.response == "error") {
          alert(data.msg);
        } else {
          console.log(data);
        }
      },
      error: function (error) {
        alert(`Error ${error}`);
      },
    });
  }

  function unlikeCommentAjax(type, id, thisObj) {
    $.ajax({
      url: "https://schotest.com/api/comments/unlike",
      type: "POST",
      data: {
        comment_id: id,
        type: type,
      },
      dataType: "json",
      success: function (data) {
        if (data.response == "success") {
          thisObj.children("i").removeClass("fa-thumbs-up");
          thisObj.children("i").addClass("fa-thumbs-o-up");
          if (thisObj.children("span").text() == "Unlike")
            thisObj.children("span").text("Like");
        } else if (data.response == "error") {
          alert(data.msg);
        } else {
          console.log(data);
        }
      },
      error: function (error) {
        alert(`Error ${error}`);
      },
    });
  }

  function reportCommentAjax(type, id, thisObj) {
    $.ajax({
      url: "https://schotest.com/api/comments/report",
      type: "POST",
      data: {
        comment_id: id,
        type: type,
      },
      dataType: "json",
      success: function (data) {
        if (data.response == "success") {
          thisObj.children("i").removeClass("fa-flag-o");
          thisObj.children("i").addClass("fa-flag");
        } else if (data.response == "error") {
          alert(data.msg);
        } else {
          console.log(data);
        }
      },
      error: function (error) {
        alert(`Error ${error}`);
      },
    });
  }
});
