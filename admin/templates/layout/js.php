<!-- Js Config -->
<script type="text/javascript">
    var PHP_VERSION = parseFloat('<?= phpversion() ?>'.replaceAll('.', ','));
    var CONFIG_BASE = '<?= $configBase ?>';
    var TOKEN = '<?= TOKEN ?>';
    var ADMIN = '<?= ADMIN ?>';
    var ASSET = '<?= ASSET ?>';
    var LINK_FILTER = '<?= (!empty($linkFilter)) ? $linkFilter : '' ?>';
    var ID = <?= (!empty($id)) ? $id : 0 ?>;
    var COM = '<?= (!empty($com)) ? $com : '' ?>';
    var ACT = '<?= (!empty($act)) ? $act : '' ?>';
    var TYPE = '<?= (!empty($type)) ? $type : '' ?>';
    var HASH = '<?= $func->generateHash() ?>';
    var ACTIVE_GALLERY = <?= (!empty($flagGallery) && !empty($gallery)) ? 'true' : 'false' ?>;
    var BASE64_QUERY_STRING = '<?= base64_encode($_SERVER['QUERY_STRING']) ?>';
    var LOGIN_PAGE = <?= (empty($_SESSION[$loginAdmin]['active'])) ? 'true' : 'false' ?>;
    var MAX_DATE = '<?= date("Y/m/d", time()) ?>';
    var CHARTS = <?= (!empty($charts)) ? json_encode($charts) : '{}' ?>;
    var ADD_OR_EDIT_PERMISSIONS = <?= (!empty($com) && $com == 'user' && !empty($act) && in_array($act, array('add_permission_group', 'edit_permission_group'))) ? 'true' : 'false' ?>;
    var IMPORT_IMAGE_EXCELL = <?= (!empty($com) && $com == 'import' && !empty($config['import']['images'])) ? 'true' : 'false' ?>;
    var ORDER_ADVANCED_SEARCH = <?= (!empty($com) && $com == 'order' && !empty($config['order']['search'])) ? 'true' : 'false' ?>;
    var ORDER_MIN_TOTAL = <?= (!empty($minTotal)) ? $minTotal : 1 ?>;
    var ORDER_MAX_TOTAL = <?= (!empty($maxTotal)) ? $maxTotal : 1 ?>;
    var ORDER_PRICE_FROM = <?= (!empty($price_from)) ? $price_from : 1 ?>;
    var ORDER_PRICE_TO = <?= (!empty($price_to)) ? $price_to : ((!empty($maxTotal)) ? $maxTotal : 1) ?>;
</script>
<!-- Js Files -->
<script src="assets/js/jquery.min.js"></script>
<script src="assets/js/moment.min.js"></script>
<script src="assets/confirm/confirm.js"></script>
<script src="assets/select2/select2.full.js"></script>
<script src="assets/sumoselect/jquery.sumoselect.js"></script>
<script src="assets/datetimepicker/php-date-formatter.min.js"></script>
<script src="assets/datetimepicker/jquery.mousewheel.js"></script>
<script src="assets/datetimepicker/jquery.datetimepicker.js"></script>
<script src="assets/daterangepicker/daterangepicker.js"></script>
<script src="assets/rangeSlider/ion.rangeSlider.js"></script>
<script src="assets/js/priceFormat.js"></script>
<script src="assets/jscolor/jscolor.js"></script>
<script src="assets/filer/jquery.filer.js"></script>
<script src="assets/holdon/HoldOn.js"></script>
<script src="assets/sortable/Sortable.js"></script>
<script src="assets/js/bootstrap.js"></script>
<script src="assets/js/adminlte.js"></script>
<script src="ckeditor/ckeditor.js"></script>
<script src="assets/apexcharts/apexcharts.min.js"></script>
<script src="assets/simplenotify/simple-notify.js"></script>
<script src="assets/comment/comment.js"></script>
<script src="assets/js/apps.js"></script>

<!-- Login js -->
<script type="text/javascript">
    $(document).ready(function(){
        $(function() {
            var plus3 = true,
                plus4 = true;
            var right4 = $('.circle-4').attr('data-right');
            var top3 = $('.circle-3').attr('data-top');
            top3 = parseInt(top3);
            right4 = parseInt(right4);
            setInterval(function() {
              if (top3 <= 80 && plus3 == true) {
                top3 = top3 + 20;
                $('.circle-3').css('top', top3 + '%');
              } else {
                plus3 = false;
              }
              if (top3 >= 30 && plus3 == false) {
                top3 = top3 - 20;
                $('.circle-3').css('top', top3 + '%');
              } else {
                plus3 = true;
              }
            }, 2000);
            setInterval(function() {
              var pos = (Boolean(Math.round(Math.random()))) ? 'top' : 'right';
              if (right4 <= 70 && plus4 == true) {
                right4 = right4 + 20;
                $('.circle-4').css(pos, right4 + '%');
                plus4 = Boolean(Math.round(Math.random()));
              } else {
                plus4 = false;
              }
              if (right4 >= 30 && plus4 == false) {
                right4 = right4 - 20;
                $('.circle-4').css(pos, right4 + '%');
                plus4 = Boolean(Math.round(Math.random()));
              } else {
                plus4 = true;
              }
            }, 2000);
            setTimeout(function() {
              $('.login-info-company').addClass('show');
            }, 100);

        })
    })
</script>



<script type="text/javascript">
  $(document).ready(function() {
    Select2RemoteAjax();
  }); 

function Select2RemoteAjax() {
  var select2_remote = $('.js_select2_remote');
  select2_remote.select2({
    language: "vi",
    allowClear: true,
    searchInputPlaceholder: 'Nhập từ khóa tìm kiếm...',
    selectionCssClass: 'js_select2_remote',
    width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' : 'style',
    placeholder: $(this).data('placeholder'),
    dropdownParent: $(this).data('data-dropdown-parent') ? $($(this).data('data-dropdown-parent')) : $(document.body),
    ajax: {
      url: function url() {
        return $(this).attr('data-search');
      },
      dataType: 'json',
      type: "GET",
      quietMillis: 50,
      data: function data(params) {
        return {
          q: params.term
        };
      },
      processResults: function processResults(data) {
        console.log(data);
        return {
          results: $.map(data, function (item) {
            return {
              id: item.id,
              text: item.name,
              description: item.description,
              icon: item.icon,
              price: item.price,
              right_text: item.right_text,
              right_description: item.right_description
            };
          })
        };
      }
    },
    templateResult: function templateResult(data) {
      var $icon;

      if (data.icon !== '' && typeof data.icon !== "undefined") {
        $icon = "<div class='select2-result-repository__avatar'><i class='" + data.icon + "'></i></div>";
      } else {
        $icon = '';
      }

      var $container = $("<div class='select2-result-repository select2-result select2-result-location clearfix'>" + $icon + "<div class='select2-result-repository__meta'>" + "<div class='select2-result-repository__wrap__left'>" + "<div class='select2-result-repository__title'></div>" + "<div class='select2-result-repository__description'></div>" + "</div>" + "<div class='select2-result-repository__wrap__right'>" + "<div class='select2-result-repository__note select2-result-repository__right_title'></div>" + "<div class='select2-result-repository__note select2-result-repository__right_description'></div>" + "</div>" + "</div>" + "</div>");
      $container.find(".select2-result-repository__title").text(data.text);
      $container.find(".select2-result-repository__description").text(data.description);
      $container.find(".select2-result-repository__price").text(data.price);
      $container.find(".select2-result-repository__right_title").text(data.right_text);
      $container.find(".select2-result-repository__right_description").text(data.right_description);
      return $container;
    }
  }).on('select2:select', function (e) {
    var data = e.params.data;

    if (data.id == 'add') {
      $(this).val(null).trigger('change');
      $($(this).attr('data-trigger')).trigger('click');
    } else {
      var trigger = $(this).attr('data-trigger');
      var fill = $(this).attr('data-fill');

      if (typeof trigger !== 'undefined' && trigger !== '') {
        $(trigger).trigger('click');
      }

      if (typeof fill !== 'undefined' && fill !== '') {
        $(fill).val(data.text);
      }
    }
  });
};

</script>
