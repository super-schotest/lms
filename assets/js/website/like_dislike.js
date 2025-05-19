$(document).ready(function () {
  $("#like").on("click", function () {
    like($(this));
  });
  $("#dislike").on("click", function () {
    dislike($(this));
  });

  getLikes();
});

function getLikes() {
  $.ajax({
    url: "https://schotest.com/api/blog/getLikes/" + blog_id,
    type: "GET",
    dataType: "json",
    success: function (data) {
        $("#likes_count").html(data.response);
    },
    error: function (err) {
      console.log(err);
    },
  });
}
function like(thisObj) {
  $.ajax({
    url: "https://schotest.com/api/blog/like",
    type: "POST",
    dataType: "json",
    data: {
      blog_id: blog_id,
    },
    success: function (data) {
      switch (data.status) {
        case "success":
          {
            if (thisObj.next().children("i.fa-thumbs-down").length > 0) {
              thisObj.next().children("i").removeClass("fa-thumbs-down");
              thisObj.next().children("i").addClass("fa-thumbs-o-down");
            }
            if (thisObj.children("i.fa-thumbs-up").length > 0) {
              thisObj.children("i").removeClass("fa-thumbs-up");
              thisObj.children("i").addClass("fa-thumbs-o-up");
            } else {
              thisObj.children("i").removeClass("fa-thumbs-o-up");
              thisObj.children("i").addClass("fa-thumbs-up");
            }
            getLikes();
          }
          break;
        case "error":
          alert(data.response);
          break;
      }
    },
    error: function (err) {
      console.log(err);
    },
  });
}

function dislike(thisObj) {
  $.ajax({
    url: "https://schotest.com/api/blog/dislike",
    type: "POST",
    dataType: "json",
    data: {
      blog_id: blog_id,
    },
    success: function (data) {
      switch (data.status) {
        case "success":
          {
            if (thisObj.prev().children("i.fa-thumbs-up").length > 0) {
              thisObj.prev().children("i").removeClass("fa-thumbs-up");
              thisObj.prev().children("i").addClass("fa-thumbs-o-up");
            }
            if (thisObj.children("i.fa-thumbs-down").length > 0) {
              thisObj.children("i").removeClass("fa-thumbs-down");
              thisObj.children("i").addClass("fa-thumbs-o-down");
            } else {
              thisObj.children("i").removeClass("fa-thumbs-o-down");
              thisObj.children("i").addClass("fa-thumbs-down");
            }
            getLikes();
          }
          break;
        case "error":
          alert(data.response);
          break;
      }
    },
    error: function (err) {
      console.log(err);
    },
  });
}
