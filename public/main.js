
$(document).ready(function() {

      $('#searchinput').on('keyup', function() {
        var value = $(this).val().toLowerCase();
        $('.blog-card').filter(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
        });
    })
getdata();
   $('.addblogsubmit').click(function(e) {
        e.preventDefault();

       let content = blogEditor.getData();


        var formData = new FormData(document.getElementById('addblogfrm'));
        formData.set('content', content);

        $.ajax({
            url: "/store",
            method: "POST",
            data: formData,
            contentType: false,
            processData: false,
            success: function(response) {
                if (response.status === 400) {
                    $('.error-msg').html("");
                    $.each(response.errors, function (key, err_val) {
                        $('.error-msg').append('<div class="alert alert-warning alert-dismissible fade show" role="alert">\
                                <strong>'+ err_val + '</strong> .\
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>\
                              </div>')
                    })
                }
                else{
                 $('#addblog').modal('hide');
                $('#addblogfrm').trigger('reset');
                   alertify.set('notifier','position', 'top-center');
                  alertify.success(response.Message);
                  getdata();
                }


            }

        });
    });


    function getdata(){

        $.ajax({
            url: "/fetch",
            method: "GET",
            dataType:'json',
            success:function(data){
                $('#tbody').html('');
              $.each(data,function(key,val){
let date = new Date(val.created_at);
let formattedDate = date.toLocaleDateString('en-GB');
        $('#tbody').append('<tr>\
                        <td>'+val.id+'</td>\
                        <td> '+val.title+' </td>\
                        <td > '+val.short_description+' </td>\
                     <td><img src="/Blog-images/' + val.image + '" alt="" width="200px" height="200px"></td>\
                        <td>'+formattedDate+'</td>\
                            <td><button class="btn btn-danger btn-sm delete-btn" value="'+val.id+'">Delete</button>\
                        </td>\
                    </tr>');
              })

            }

        })
    }

     $(document).on('click', '.delete-btn', function (e) {
        e.preventDefault()
        var delete_id = $(this).val();
        $('#deleteModal').modal('show')
        $('#deleblogid').val(delete_id)
    })
    $(document).on('click', '.confirm-delete', function (e) {
        e.preventDefault()
        var id = $('#deleblogid').val()
        var csrfToken = $('meta[name="csrf-token"]').attr('content');
        $.ajax({
            type: "DELETE",
            url: '/delete/'+id,
            datatype: 'json',
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            success: function (response) {
                if (response.status == 200) {
                alertify.set('notifier','position', 'top-center');
               alertify.success(response.message);
                    $('#deleteModal').modal('hide')
                    getdata()
                }
                else {
                    alert(response.message)
                }
            }
        })
    })


})

