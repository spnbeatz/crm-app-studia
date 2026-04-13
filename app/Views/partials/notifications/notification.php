<!-- komponent powiadomienia push -->

<div class="notification">
    <img src="/public/assets/icons/<?= $flash['type'] ?>.png" alt="">
    <p><?= $flash['message'] ?></p>
    <button data-closeNotify>
        <img src="/public/assets/icons/close.png" alt="">
    </button>
</div>
<script>
    // usuwa z widoku powiadomienie po 5 sekundach
    setTimeout(() => {
        document.querySelector('.notification')?.remove();
    }, 5000);
</script>