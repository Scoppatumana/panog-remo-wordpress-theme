/* PANOG theme: photo picker for the "Page content" box */
jQuery(function ($) {
  $(document).on("click", ".pz-pick", function (e) {
    e.preventDefault();
    var w = $(this).closest(".pz-img");
    var fr = wp.media({ title: "Choose a photo", button: { text: "Use this photo" }, multiple: false, library: { type: "image" } });
    fr.on("select", function () {
      var a = fr.state().get("selection").first().toJSON();
      w.find("input").val(a.id);
      w.find("img").attr("src", a.sizes && a.sizes.medium ? a.sizes.medium.url : a.url);
    });
    fr.open();
  });
  $(document).on("click", ".pz-reset", function (e) {
    e.preventDefault();
    var w = $(this).closest(".pz-img");
    w.find("input").val("");
    w.find("img").attr("src", w.data("def"));
  });
});
