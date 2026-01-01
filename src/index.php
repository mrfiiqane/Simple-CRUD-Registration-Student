<!DOCTYPE html>
<html>

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CRUD - Operation Form</title>
  <!-- <link
      rel="stylesheet"
      href="./bootstrap-5.3.8-dist/css/bootstrap.min.css"
    /> -->
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <link href="./output.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body class="bg-gray-100 dark:bg-gray-900 dark:text-gray-100  text-center text-sm 
    sm:text-base md:text-lg lg:text-xl sm:p-3 md:p-5 lg:p-8 sm:m-4 md:m-6 lg:m-10">
  <!-- Desing,Api,JS-JQ  -->
  <div class="bg-gray-100 dark:bg-gray-900 w-full md:w-[80%] sm:w-[90%] mx-auto my-5 p-5 
      sm:p-1 md:p-4 rounded-lg md:rounded-3xl shadow-lg m:p-2">
    <!-- Card Container -->
    <div class="dark:bg-gray-800 shadow-xl rounded-2xl p-8  md:p-2">
      <!-- Header + Button -->
      <div class="flex flex-col sm-flex-col md:flex-row gap-2 items-center justify-between mb-6">
        <h1 class=" sm:text-md font-bold text-gray-900 dark:text-gray-100">
          User Info
        </h1>

        <button
          class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 sm:text-md cursor-pointer rounded-xl shadow" id="addNew">
          Add New User
        </button>
      </div>

      <!-- Table -->
      <div class="overflow-x-auto">
        <table class="w-full sm:px-2 sm:py-1 border-collapse" id="student_table">
          <thead
            class="w-full bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300">
            <tr>
              <th class="px-2 py-3 sm:p-0.5 font-semibold">ID</th>
              <th class="px-2 py-3 sm:p-0.5 font-semibold">Name</th>
              <th class="px-2 py-3 sm:p-0.5 font-semibold">Class</th>
              <th class="px-2 py-1 font-semibold text-center whitespace-nowrap">Action</th>
            </tr>
          </thead>

          <tbody class="divide-y dark:divide-gray-600">

          </tbody>
        </table>
      </div>

      <!-- Modal -->
      <div id="StudentModel"
        class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">
        <div
          class="bg-white dark:bg-gray-800  max-w-lg rounded-2xl shadow-2xl sm:p-2 sm:my-4 p-6 animate-fadeIn my-10 mx-auto">
          <div class="flex items-center justify-between mb-4">
            <h2 class=font-semibold dark:text-white">User Info</h2>

            <button
              onclick="closeModal()"
              class="text-gray-500 cursor-pointer hover:text-gray-800 dark:hover:text-white transition-colors">
              &times;
            </button>
          </div>

          <!-- form ka userka  -->
          <div class="mb-6 text-gray-700 dark:text-gray-300">
            <form action="" id="student_form" class="space-y-4">
              <div class="form_group text-1xl">
                <!-- name ka iyo api.php waa in post isku mid noqdaan  -->
                <input type="hidden" id="student_id_hidden" name="old_id" value="">
                <input type="text" name="id" id="id" placeholder="Enter Student Id"
                  class="p-3 sm:p-1 w-full border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-blue-500 focus:border-blue-500 mb-4 dark:bg-gray-700 dark:text-white">
                <input type="text" name="name" id="name" placeholder="Enter Student Name"
                  class="p-3 sm:p-1 w-full border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-blue-500 focus:border-blue-500 mb-4 dark:bg-gray-700 dark:text-white">
                <input type="text" name="class" id="class" placeholder="Enter Student Class"
                  class="p-3 sm:p-1 w-full border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-blue-500 focus:border-blue-500 mb-4 dark:bg-gray-700 dark:text-white">
              </div>

              <div class="flex justify-end gap-3 pt-4 border-t border-gray-200 dark:border-gray-700">
                <button type="submit"
                  class="px-4 py-2 bg-blue-700 text-white rounded-lg hover:bg-blue-800 cursor-pointer transition-colors">
                  Save changes
                </button>

                <button
                  onclick="closeModal()"
                  class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 cursor-pointer transition-colors">
                  Close
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>

      <!-- ANIMATION STYLE -->
      <style>
        @keyframes fadeIn {
          from {
            opacity: 0;
            transform: scale(0.95);
          }

          to {
            opacity: 1;
            transform: scale(1);
          }
        }

        .animate-fadeIn {
          animation: fadeIn 0.2s ease-out;
        }
      </style>
    </div>
  </div>
</body>
<!-- jquery & ajax cdn & bootstrap js
 <script src="./bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script> -->
<script
  src="https://code.jquery.com/jquery-3.7.1.min.js"
  integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo="
  crossorigin="anonymous"></script>
<script src="./script.js"></script>

</html>