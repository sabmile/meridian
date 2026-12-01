$('.racht').click(function(){
		$('.overlay, #modal-raschet').fadeIn();
	});

	$('.modal .close').click(function(){
		$('.overlay, .modal').fadeOut();
	});
	
$(document).on('submit','.modal form', function(ev){ 
	    var f_id = $(this).data('id');
	    var frm = $('#'+f_id+' form');
	    var m_method=$(this).attr('method');
	    var m_action=$(this).attr('action'); 
	    $.ajax({ 
	        type: m_method, 
	        url: m_action, 
	        data: frm.serialize(), 
	        success: function (result) { 
	            var data = $(result).find('#'+f_id).html(); 
	            $('#'+f_id).html(data); 
	        } 
	    });         
	    ev.preventDefault(); 
	});