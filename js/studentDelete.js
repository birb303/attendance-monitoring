document.addEventListener("DOMContentLoaded", () => {
  const deleteModal = document.getElementById("deleteModal");
  const closeModal = document.getElementById("closeModal");
  const deleteForm = document.getElementById("deleteForm");
  const modalUID = document.getElementById("modalUID");

  // Attach click event to all delete buttons
  document.querySelectorAll(".delete-btn").forEach((button) => {
    button.addEventListener("click", () => {
      const uid = button.getAttribute("data-uid");
      modalUID.value = uid; // Pass UID to modal
      deleteModal.style.display = "flex"; // Show modal
    });
  });

  // Close modal
  closeModal.addEventListener("click", () => {
    deleteModal.style.display = "none";
  });

  // Close modal when clicking outside modal content
  window.addEventListener("click", (event) => {
    if (event.target === deleteModal) {
      deleteModal.style.display = "none";
    }
  });
});
