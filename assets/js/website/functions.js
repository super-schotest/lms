$('document').ready(function () {
    //write your code
    $('.fa-eye').on('click', () => {
        let getType = $('#password').attr('type');
        $('#password').attr('type', (getType === 'text')? 'password': 'text');
    });
});