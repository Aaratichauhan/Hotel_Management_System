<!-- Include Bootstrap's JavaScript and CSS if not already included -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
  integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>



<script>
  function alert(type, msg) {
    let bs_class = (type === 'success') ? 'alert-success' : 'alert-danger';
    let element = $(`<div class="alert alert-${type} alert-dismissible fade show custom-alert" role="alert">
     <strong>${msg}</strong>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
      `);
    $('body').append(element);

    setTimeout(() => {
      element.alert('close');
    }, 5000);
  }

</script>