<?php
/**
 * Главная страница с двумя вкладками
 * @var bool $is_logged_in
 */
?>
<div class="row">
    <div class="col-md-12">
        <?php include Kohana::find_file('views', 'alert_line'); ?>
        
        <ul class="nav nav-tabs" role="tablist">
            <li class="active">
                <a href="#servers" role="tab" data-toggle="tab">
                    <span class="glyphicon glyphicon-hdd"></span> 
                    <?php echo __('Сервера ТС'); ?>
                </a>
            </li>
            <li>
                <a href="#types" role="tab" data-toggle="tab">
                    <span class="glyphicon glyphicon-tags"></span> 
                    <?php echo __('Типы ТС'); ?>
                </a>
            </li>
        </ul>
        
        <div class="tab-content">
            <!-- Вкладка 1: Серверы (активна по умолчанию) -->
            <div class="tab-pane fade in active" id="servers">
                <?php 
                echo View::factory('ts/_servers_tab', array(
                    'is_logged_in' => $is_logged_in
                )); 
                ?>
            </div>
            
            <!-- Вкладка 2: Типы -->
            <div class="tab-pane fade" id="types">
                <?php 
                echo View::factory('ts/_types_tab', array(
                    'is_logged_in' => $is_logged_in
                )); 
                ?>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
(function() {
    // Функция для активации вкладки
    function activateTab(hash) {
        if (!hash) {
            // По умолчанию показываем вкладку "Сервера ТС"
            hash = '#servers';
        }
        
        var tabLink = document.querySelector('.nav-tabs a[href="' + hash + '"]');
        if (!tabLink) return;
        
        // Находим родительский li
        var li = tabLink.parentNode;
        var ul = li.parentNode;
        
        // Убираем active у всех li
        var allLis = ul.querySelectorAll('li');
        for (var i = 0; i < allLis.length; i++) {
            allLis[i].classList.remove('active');
        }
        
        // Добавляем active текущему li
        li.classList.add('active');
        
        // Показываем нужный tab-pane
        var targetId = hash.substring(1); // убираем #
        var tabContent = document.querySelector('.tab-content');
        var allPanes = tabContent.querySelectorAll('.tab-pane');
        for (var i = 0; i < allPanes.length; i++) {
            allPanes[i].classList.remove('active');
            allPanes[i].classList.remove('in');
        }
        
        var targetPane = document.getElementById(targetId);
        if (targetPane) {
            targetPane.classList.add('active');
            targetPane.classList.add('in');
        }
    }
    
    // Активируем вкладку при загрузке страницы
    var hash = window.location.hash;
    if (hash) {
        activateTab(hash);
    } else {
        // Если якоря нет - показываем "Сервера ТС"
        activateTab('#servers');
    }
    
    // При клике на вкладку обновляем якорь в URL
    var tabs = document.querySelectorAll('.nav-tabs a');
    for (var i = 0; i < tabs.length; i++) {
        tabs[i].addEventListener('click', function(e) {
            var href = this.getAttribute('href');
            if (history.pushState) {
                history.pushState(null, null, href);
            } else {
                window.location.hash = href;
            }
        });
    }
})();
</script>