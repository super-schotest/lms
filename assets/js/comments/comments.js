
let show_error = $('#err_show');
let URL = $('#comment_base_url').val()+'allComments';
let parent_comment_box = $('#parent_comment_box');
let total_comment_count = $('#total_comment_count');

let postId = $('#post_id').val();


$(document).ready(function () {


 //$('#chekc_con').click(function(){
$.post(URL,{actionReqst:'SHOW_COMMENT',postId:postId},function(data,status){
		
		if(data.textStatus == "SHOW_COMMENT"){
			

			let cmnt_data = JSON.parse(atob(data.data));
			let cmnt_data_reply = JSON.parse(atob(data.data));

			cmnt_data = cmnt_data.Db_data.data_parent;
			cmnt_data_reply = cmnt_data_reply.Db_data.data_reply;

			total_comment_count.text(comment_count(cmnt_data.length+cmnt_data_reply.length));
			

			for(let i  in cmnt_data){


				parent_comment_box.append (`<div class="parent-repty-box text-left"> 
                                      <div class="main-perant-box">
                                                    <div class="comment-box d-flex">
                                                        
                                                        <div class="com-icon">
                                                        <img src="${cmnt_data[i].image}">
                                                        </div>
                                                        <div class="com-detail">
                                                        <p> <b>${cmnt_data[i].name}</b> <br>
                                                        ${cmnt_data[i].cmnt}
                                                        </p>
                                                        </div>
                                                                             
                                                    </div>

                                      <div class="parent-btn-group-section">
                                        <!-- <button  class="btn btn-white mb-2" onclick="like_s(${cmnt_data[i].id},'CMNT_REPLY')">
                                            <i class="fas fa-thumbs-up"></i> <b>1321</b>
                                         </button> -->

                                          <button class="btn  btn-white mb-2" role="button" aria-expanded="false" data-toggle="collapse" data-target="#parentReply_${cmnt_data[i].id}"  aria-controls="parentReply_${cmnt_data[i].id}">REPLY</button>
                                          <i>${cmnt_data[i].cmnt_now_times}</i>	

                                        <div class="input-group mb-3 collapse" id="parentReply_${cmnt_data[i].id}">
                                              <input type="text" class="form-control" placeholder="wright here to Reply..." aria-label="Recipient's username" aria-describedby="basic-addon2">
                                              <div class="input-group-append">
                                                <button onclick="commentReply(this,${cmnt_data[i].id});" class="btn btn-outline-secondary" type="button">Reply </button>
                                              </div>                                              
                                        </div>
                                       </div>
                                     </div>
										<!--  -->
                                        <div class="comment-reply-${cmnt_data[i].id}">
                                        
                                        
                                         </div>
                                         <!--  -->



                                    </div>`);

				
				} //loop end.

			for(let r in cmnt_data_reply){
				let comment_reply_show = $(".comment-reply-"+cmnt_data_reply[r].parent_id);

				comment_reply_show.append(`<div class="reply-box">
                                        <div class="comment-box d-flex">
                                                        
                                                        <div class="com-icon">
                                                        <img src="${cmnt_data_reply[r].image}">
                                                        </div>
                                                        <div class="com-detail">
                                                        <p> <b>${cmnt_data_reply[r].name}</b> <br>
                                                        ${cmnt_data_reply[r].cmnt_reply}
                                                        </p>
                                                        </div>
                                                                             
                                                    </div>

                                        <div class="repty-btn-group-section">

                                       <!--  <button  class="btn btn-white mb-2" onclick="like_s(${cmnt_data_reply[r].id},'CMNT_REPLY')">
                                            <i class="fas fa-thumbs-up"></i> <b>1321</b>
                                         </button> -->

                                          <button class="btn  btn-white mb-2" role="button"
                                           aria-expanded="false" 
                                           data-toggle="collapse"
                                            data-target="#cmnt_data_reply_${cmnt_data_reply[r].id}" 
                                             aria-controls="cmnt_data_reply_${cmnt_data_reply[r].id}">REPLY</button>
                                          <i>${cmnt_data_reply[r].cmnt_now_times}</i>	

                                        <div class="input-group mb-3 collapse" id="cmnt_data_reply_${cmnt_data_reply[r].id}">
                                              <input type="text" class="form-control" placeholder="wright here to Reply..." aria-label="Recipient's username" aria-describedby="basic-addon2">
                                              <div class="input-group-append">
                                                <button onclick="commentReply(this,${cmnt_data_reply[r].parent_id});" class="btn btn-outline-secondary" type="button">Reply </button>
                                              </div>                                              
                                        </div>

                                        </div>

                                        </div>`);
			}

		} //if SHOW_COMMENT end.

}); // post end
 //});



$('#btn_cmnt_parent').click(function(){
	let comment_val = $('#cmnt_parent').val();
	if(comment_val.length > 1){

		$.post(URL,{actionReqst:'ADD_COMMENT',postId:postId,postData:comment_val},function(data,status){
		
		if(data.textStatus == "USER_NOT_LOGIN"){
			$('#loginModal').modal('show');
			show_error.html(show_error_fun(data.msg,'warning'));
		}else if(data.textStatus == "FORM_ERR"){

			show_error.html(show_error_fun(data.msg,'danger'));
		}
		else if(data.textStatus == 'USER_LOGIN'){
			
			show_error.html('');

			total_comment_count.text(comment_count(1+parseInt(total_comment_count.text())));


			let cmnt_data = data.data.Db_data;
			
			parent_comment_box.prepend(`<div class="parent-repty-box text-left">
                                    <div class="main-perant-box">
                                                    <div class="comment-box d-flex">
                                                        <div class="com-icon">
                                                        <img src="${cmnt_data.image}">
                                                        </div>
                                                        <div class="com-detail">
                                                        <p> <b>${cmnt_data.name}</b> <br>
                                                        ${cmnt_data.cmnt}
                                                        </p>
                                                        </div>
                                                    </div>
                                        <div class="parent-btn-group-section">
                                       
                                        <!-- <button  class="btn btn-white mb-2" onclick="like_s(${cmnt_data.id},'CMNT_REPLY')">
                                            <i class="fas fa-thumbs-up"></i> <b>1321</b>
                                         </button> -->
                                       
                                          <button class="btn  btn-white mb-2" role="button" aria-expanded="false" data-toggle="collapse" data-target="#parentReply_${cmnt_data.id}"  aria-controls="parentReply_${cmnt_data.id}">REPLY</button>
                                          <i>${cmnt_data.cmnt_now_times}</i>

                                       <div class="input-group mb-3 collapse" id="parentReply_${cmnt_data.id}">
                                              <input type="text" class="form-control" placeholder="wright here to Reply...">
                                        	<div class="input-group-append">
                                                <button class="btn btn-outline-secondary" onclick="commentReply(this,${cmnt_data.id});" type="button">Reply </button>                                               
                                       		</div>
                                        </div>
                                    </div>
                                   </div> 
                                    <!--  -->
                                        <div class="comment-reply-${cmnt_data.id}">
                                        
                                        
                                         </div>
                                         <!--  -->
                                </div>
                                    `);

		}



		});


	}else{
		show_error.html(show_error_fun('Wright  here  to comment...'));
	}

});


});



function show_error_fun($msg,color = "primary"){
return  `<div class="alert alert-${color} alert-dismissible fade show" role="alert">
		${$msg}<button type="button" class="close" data-dismiss="alert" aria-label="Close">
        <span aria-hidden="true">&times;</span>
        </button>
        </div>`;
}



function commentReply(evt,rId){
let replyId = parseInt(rId);
let postReplyData =  evt.parentElement.parentElement.children[0].value;



if(postReplyData.length > 1){

		$.post(URL,{actionReqst:'REPLY_COMMENT',postId:replyId,postData:postReplyData},function(data,status){
		
		if(data.textStatus == "USER_NOT_LOGIN"){
			
			show_error.html(show_error_fun(data.msg,'warning'));
			$('#loginModal').modal('show');
		}else if(data.textStatus == "FORM_ERR"){

			show_error.html(show_error_fun(data.msg,'danger'));
		}
		else if(data.textStatus == 'USER_LOGIN'){

			show_error.html('');

			total_comment_count.text(comment_count(1+parseInt(total_comment_count.text())));
			let add_reply_data = data.data.Db_data;
			//console.log(add_reply_data,add_reply_data.parent_id);


				let comment_reply_show = $(".comment-reply-"+add_reply_data.parent_id);

				comment_reply_show.prepend(`<div class="reply-box">
                                        <div class="comment-box d-flex">
                                                        
                                                        <div class="com-icon">
                                                        <img src="${add_reply_data.image}">
                                                        </div>
                                                        <div class="com-detail">
                                                        <p> <b>${add_reply_data.name}</b> <br>
                                                        ${add_reply_data.cmnt_reply}
                                                        </p>
                                                        </div>
                                                                             
                                                    </div>

                                        <div class="repty-btn-group-section">

                                        <!-- <button  class="btn btn-white mb-2" onclick="like_s(${add_reply_data.id},'CMNT_REPLY')">
                                            <i class="fas fa-thumbs-up"></i> <b>1321</b>
                                         </button> -->

                                          <button class="btn  btn-white mb-2" role="button"
                                           aria-expanded="false" 
                                           data-toggle="collapse"
                                            data-target="#cmnt_data_reply_${add_reply_data.id}" 
                                             aria-controls="cmnt_data_reply_${add_reply_data.id}">REPLY</button>
                                          <i>${add_reply_data.cmnt_now_times}</i>	

                                        <div class="input-group mb-3 collapse" id="cmnt_data_reply_${add_reply_data.id}">
                                              <input type="text" class="form-control" placeholder="wright here to Reply..." aria-label="Recipient's username" aria-describedby="basic-addon2">
                                              <div class="input-group-append">
                                                <button onclick="commentReply(this,${add_reply_data.parent_id});" class="btn btn-outline-secondary" type="button">Reply </button>
                                              </div>                                              
                                        </div>

                                        </div>

                                        </div>`);
				}
		});

		
		}else{

		show_error.html(show_error_fun('Wright  here  to reply...'));
	}


} //function end.

like_show();

function like_show(){
	
	$.post(URL,{actionReqst:'LIKE_SHOW',postId:postId},function(data,status){
		
		if(data.textStatus == "LIKE_SHOW"){
			//console.log(data.data);			
			$('#like_show_id').text(data.data.total_like);
		}
		
	});
}

function like_s(cmnt_id,which_like){
	
	$.post(URL,{actionReqst:'LIKE_S',cmnt_id:cmnt_id,which_like:which_like},function(data,status){
		
		if(data.textStatus == "USER_NOT_LOGIN"){
			
			show_error.html(show_error_fun(data.msg,'warning'));
			$('#loginModal').modal('show');
		}
		else if(data.textStatus == 'USER_LOGIN'){
			//console.log(data);
			if(data.msg == "ALREADY_LIKE"){
				show_error.html(show_error_fun('You already liked this blog.','warning'));
			}else{
				show_error.html('');
				like_show();
			}
			

		}
	});
}



function comment_count($length){
	return $length;
}