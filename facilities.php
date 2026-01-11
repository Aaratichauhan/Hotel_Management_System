<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>facilities</title>
  <?php
  require('inc/links.php');
  ?>
  <style>
    .pop:hover {
      border-top-color: var(--teal) !important;
      transform: scale(1.03);
      transition: all 0.3s;
    }

    .more-content {
      display: none;
      /* Initially hide the extra content */
    }

    .read-more-btn {
      color: blue;
      cursor: pointer;
      margin-left: 5px;
      text-decoration: underline;
    }
  </style>
</head>

<body class="bg-light">

  <?php
  require('inc/header.php');
  ?>

  <div class="my-5 px-4">
    <h2 class="fw-bold h-font text-center">OUR FACILITIES</h2>
    <div class="h-line bg-dark"></div>
    <p class="text-center mt-3">
      Lorem, ipsum dolor sit amet consectetur adipisicing elit.
      Provident sit animi odit, inventore at molestias in. <br>
      Voluptate iste mollitia non qui, officiis asperiores obcaecati iure unde esse, sequi quo delectus!
    </p>
  </div>

  <div class="container">
    <div class="row">
      <?php
      $res = selectALL('facilities');
      $path = FACILITIES_IMG_PATH;

      while ($row = mysqli_fetch_assoc($res)) {
        // print_r($row);
        echo " <div class='col-lg-4 col-md-6 mb-5 px-4'>
                <div class='bg-white rounded shadow p-4 border-top border-4 border-dark pop'>
                  <div class='d-flex align-items-center mb-2'>
                    <img src='$path$row[image]' width='40px'>
                    <h5 class='m-0 ms-3'>$row[name]</h5>
                  </div>
                  <div class='product-description'>
                      $row[description]
                  </div>
                </div>
              </div>";
      }
      ?>
    </div>
  </div>

  <?php
  require('inc/footer.php');
  ?>

  <script>
    $(document).ready(function () {
      const limit = 22; // The word limit
      // Select all elements with the class 'product-description'
      const $descriptionContainers = $('.product-description');

      $descriptionContainers.each(function () {
        const $container = $(this);
        const fullText = $container.text().trim();
        const words = fullText.split(' ');

        if (words.length > limit) {
          // Truncate the text
          const snippetText = words.slice(0, limit).join(' ') + ' ';
          const moreText = words.slice(limit).join(' ');

          // Rebuild the HTML content using jQuery
          $container.html(`
                <span class="snippet">${snippetText}</span><span class="dots"></span>
                <span class="more-content">${moreText}</span>
                <a href="javascript:void(0)" class="read-more-btn">...Read more</a>
            `);
        }
      });

      // Use event delegation to handle clicks on dynamically created buttons
      // Attach listener to the document and filter for '.read-more-btn'
      $(document).on('click', '.read-more-btn', function (event) {
        event.preventDefault();
        const $button = $(this);
        // Find the closest parent container to this button
        const $container = $button.closest('.product-description');
        const $moreContent = $container.find('.more-content');
        const $dots = $container.find('.dots');

        if ($moreContent.is(':hidden')) {
          $moreContent.show();
          $dots.hide();
          $button.text('...Read less');
        } else {
          $moreContent.hide();
          $dots.show();
          $button.text('...Read more');
        }
      });
    });
  </script>

</body>

</html>