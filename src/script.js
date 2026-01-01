$(document).ready(function () {
  LoadData(); //soo kici database ka waxa ku jira
  let btn_Action = "insert";

  // 1. Furitaanka Modal-ka
  $("#addNew").on("click", function () {
    // Hubi in mode-ku yahay mid cusub
    $("#student_form")[0].reset();
    $("#StudentModel").removeClass("hidden").addClass("flex");
    // $("#student_id_hidden").val('');
  });

  // 2. Xidhitaanka Modal-ka
  function closeModal() {
    $("#StudentModel").removeClass("flex").addClass("hidden");
  }
  // xir shaqada 'closeModal()'
  window.closeModal = closeModal;

  $("#student_form").on("submit", function (event) {
    event.preventDefault();
    // get in form data this.id,name,class,         0 arrayda 1aad
    let form_data = new FormData($("#student_form")[0]);
    if (btn_Action == "insert") {
      form_data.append("action", "registerstudents");
    } else {
      form_data.append("action", "updatestudents");
    }
    // (hidden input) oo uu server-ku isticmaali doono
    form_data.append("old_id", $("#student_id_hidden").val());
    // Haddii ID-ga uu ku jiro form_data, markaa waa Update Haddi aad isticmaalaysid 'student_id' labada meel, waa inaad kala saartaa. waxaan u malaynaynaa in 'registerstudents' uu yahay default.

    // adds the action form value  userka soo qoray kudaba xiraa

    // method
    // datatype
    // url

    $.ajax({
      method: "POST",
      dataType: "JSON",
      url: "api.php",
      data: form_data,
      processData: false,
      contentType: false,

      // status true ama false ka sugayna data shar iyo kheyr e wada
      success: function (data) {
        if (data.status) {
          // alert("Xogta si guul ah ayaa loo diray!");
          btn_Action = "insert";

          let status = data.status;
          let response = data.data;

          // formka tirtir kadib marka la isdiwangaliyo
          $("#student_form")[0].reset();
          closeModal();
          $("#student_table tbody").empty(); // Tirtir xogta hore
          LoadData(); // Soo celi xogta cusub
        } else {
          alert("error: " + data.data);
        }
      },
      error: function (data) {
        alert("error server");
      },
    });
  });

  //4. khriska Xogta oo dhan, data la dirayaa in la soo qaado
  function LoadData() {
    let sendData = {
      action: "readAll",
    };
    $.ajax({
      method: "POST",
      dataType: "JSON",
      url: "api.php",
      data: sendData,

      success: function (data) {
        let status = data.status;
        let response = data.data;
        // furo html iyo tr
        // let html = "";
        let tr = "";

        if (status) {
          // dadkii oo dhan u haya xogtooda oo item wa obqo object oo data hadday badantahay ku dulwareeg loop ama object
          response.forEach((item) => {
            tr += `<tr class=" border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700">`;
            // mid mid usoo qabo
            for (let i in item) {
              tr += `<td class="py-4 sm:px-2">${item[i]}</td>`;
            }
            tr += `<td class="text-center w-auto p-1 m-1"> 
            <button data-id="${item.id}" class="update_info bg-blue-600 cursor-pointer hover:bg-blue-800 text-white px-5 py-2 mx-1 my-1.5 rounded-lg">
              <i class="fa-solid fa-pencil"></i> Edit 
            </button>

            <button data-id="${item.id}" class="delete_info bg-red-600 cursor-pointer hover:bg-red-800 text-white px-5 py-2 
                mx-1 my-1.5 rounded-lg">
              <i class="fa-solid fa-trash"></i> Delete</button>
              </td>`;
            tr += "</tr>";
          });
        }
        $("#student_table tbody").html(tr); // Ku shub xogta table-ka
      },
      error: function (data) {
        console.error("Qalad dhacay markii la soo akhrinayay xogta.");
      },
    });
  }

  // 5. Soo Akhriska Xogta Hal Student Ka hor inta aan la Edit-gareyn
  function fetchInfo(id) {
    let sendData = {
      action: "readStudentInfo",
      id: id,
    };
    $.ajax({
      method: "POST",
      dataType: "JSON",
      url: "api.php",
      data: sendData,

      success: function (data) {
        let status = data.status;
        let response = data.data;
        // // furo html iyo tr
        let html = "";
        let tr = "";

        if (status) {
          // Ku shub xogta foomka modal-ka
          $("#id").val(response[0].id); // ID-ga la arko user wuu badali karaa
          $("#student_id_hidden").val(response[0].id); // OLD ID hidden, loo diro server
          $("#name").val(response[0].name);
          $("#class").val(response[0].class);
          $("#StudentModel").removeClass("hidden").addClass("flex");
          btn_Action = "update";

          // $("#form_action").val("update_info");
        } else {
          alert("Culeys ayaa ku yimid soo akhriska macluumaadka.");
        }
      },
      error: function (data) {},
    });
  }

  $("#student_table").on("click", "button.update_info", function (event) {
    event.preventDefault();

    let id = $(this).data("id");

    fetchInfo(id);
  });

  // 6. Delete and Update Button Click Event
  $("#student_table").on("click", "button.delete_info", function () {
    let id = $(this).data("id");

    $.ajax({
      method: "POST",
      url: "api.php",
      data: {
        action: "deletestudents",
        id: id,
      },
      dataType: "JSON",
      success: function (data) {
        if (data.status) {
          LoadData();
        } else {
          alert("Delete failed: " + data.data);
        }
      },
      error: function () {
        alert("Server error");
      },
    });
  });
});
