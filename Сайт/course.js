document.querySelector("#getAnswer").addEventListener("click", () => {
  document.querySelector("#modalCourseBackground").classList.remove("hidden");
});

document
  .querySelector("#modalCourseBackground")
  .addEventListener("click", () => {
    document.querySelector("#modalCourseBackground").classList.add("hidden");
  });
