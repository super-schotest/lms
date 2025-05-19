$(document).ready(function () {
    $('#state').on('change', function () {
        $.ajax({
            url: baseUrl + 'get-district',
            type: 'POST',
            dataType: "json",
            data: {
                csrf_test_name: csrfHash,
                lid: $('#state').val()
            },
            success: function (data) {
                console.log(data);
                csrfHash = data.csrfHash;
                var option = [];
                $.each(data.data, function (key, value) {
                    option.push(new Option(value, key));
                });
                $('#district').val(null).trigger('change');
                $('#district').html(option).trigger('change');
            },
            error: function (data) {
                console.log('Something went wrong.');
            }
        });
    });
    $('#acc_type').on('change', function () {
        $.ajax({
            url: baseUrl + 'get-users',
            type: 'POST',
            dataType: "json",
            data: {
                csrf_test_name: csrfHash,
                acc_type: $('#acc_type').val()
            },
            success: function (data) {
                console.log(data);
                csrfHash = data.csrfHash;
                var option = [];
                $.each(data.data, function (key, value) {
                    option.push(new Option(value, key));
                });
                $('#users').val(null).trigger('change');
                $('#users').html(option).trigger('change');
            },
            error: function (data) {
                console.log('Something went wrong.');
            }
        });
    });


    /*let sidebar = document.getElementById('sidebar');
    if (sidebar) {
        sidebar.addEventListener('click', () => {
            let open = $('#sidebar');
            (open.attr('is-open') === 'true') ? open.attr('is-open', 'false') : open.attr('is-open', 'true');
            $('#basicSidebar').pmdSidebar();
        });
    }*/

    /*let item = document.querySelector('.dropdown-on-hover');
    let dropDownMenu = $(item).siblings('.dropdown-menu');
    item.addEventListener('mouseover', () => {
        dropDownMenu.addClass('show');
    });

    let d = document.querySelector('.dropdown-menu');
    d.addEventListener('mouseleave', () => {
        dropDownMenu.removeClass('show');
    });*/
});

function filterForSchools() {

}

function changeLocation() {

}

function userDetails(id, target) {
    $.ajax({
        url: baseUrl + 'get-user-data',
        type: 'POST',
        dataType: "json",
        data: {
            csrf_test_name: csrfHash,
            id: id
        },
        success: function (data) {
            console.log(data.data);
            csrfHash = data.csrfHash;
            var user = (data.data.acc_type == 1) ? "School" :
                (data.data.acc_type == 2) ? "Student" :
                    (data.data.acc_type == 4) ? "State Coordinator" : "Business Development Executive";
            var name = (user == "School") ? data.data.school_name : data.data.name;

            var emailOrSchool = (user != "Student") ?
                `<strong>Email: </strong> <span id="modal-user-email">${data.data.email}</span>. <br>`
                : `<strong>School Name: </strong> <span id="modal-user-email">${data.data.school_name}</span>. <br>`;

            var qualification = (data.data.qualification) ?
                `<strong>Qualification: </strong> <span id="modal-user-email">${data.data.qualification}</span>. <br>`
                : ``;

            var Class = (user == "Student") ?
                `<strong>Class: </strong> <span id="modal-user-email">${data.data.class}</span>. <br>`
                : ``;
            var modalString = `
            <div class="modal-header">
                <button aria-hidden="true" data-dismiss="modal" class="close" type="button">×</button>
                <div class="media-body media-middle">
                    <h3 class="pmd-card-title-text" id="modal-user-name">${name}</h3>
                    <span class="pmd-card-subtitle-text">${user}</span></div>
            </div>
            <div class="text-center pmd-modal-media">
                <img width="137" height="180" class="img-responsive"
                     style="margin: 0 auto" src="${data.data.image}" alt="Modal Media">
            </div>
            <div class="modal-body">
                ${emailOrSchool}
                ${Class}
                ${qualification}
                <strong>Address: </strong> <span id="modal-user-address">${data.data.address}</span>.
            </div>
            `;
            $('#modal-content-data').html(modalString);
            $(`#${target}`).modal("show");
            console.log(modalString);

        },
        error: function (data) {
            console.log('Something went wrong.');
        }

    });

}

