<?php
/*
Plugin Name: Remote Images
Version: 1.1.0
Description: 支持显示非本地存储的远程图片。如果数据库中的图片路径以http开头，则直接显示远程图片，不使用多尺寸缓存。统一添加no-referrer策略。
Plugin URI: http://piwigo.org/ext/extension_view.php?eid=999
Author: Piwigo Team
Author URI: http://piwigo.org
Has Settings: false
*/

if (!defined('PHPWG_ROOT_PATH')) {
    die('Hacking attempt!');
}

// 定义插件标识
define('REMOTE_IMAGES_ID', basename(dirname(__FILE__)));

// 添加事件处理程序
add_event_handler('get_derivative_url', 'remote_images_get_derivative_url', EVENT_HANDLER_PRIORITY_NEUTRAL, 5);
add_event_handler('get_src_image_url', 'remote_images_get_src_image_url', EVENT_HANDLER_PRIORITY_NEUTRAL, 2);
add_event_handler('init', 'remote_images_init');
add_event_handler('loc_end_page_header', 'remote_images_add_no_referrer');

/**
 * 插件初始化
 */
function remote_images_init() {
    load_language('plugin.lang', REMOTE_IMAGES_ID);
}

/**
 * 检查路径是否为远程URL
 * 
 * @param string $path 文件路径
 * @return bool 是否为远程URL
 */
function remote_images_is_remote_url($path) {
    return preg_match('#^https?://#i', $path);
}

/**
 * 获取图片的远程URL
 * 
 * @param int $image_id 图片ID
 * @return string|null 远程URL或null
 */
function remote_images_get_remote_url($image_id) {
    $query = '
SELECT path 
FROM '.IMAGES_TABLE.'
WHERE id = '.(int)$image_id.'
;';
    
    $result = pwg_query($query);
    if ($result && ($row = pwg_db_fetch_assoc($result))) {
        $path = $row['path'];
        if (remote_images_is_remote_url($path)) {
            return $path;
        }
    }
    
    return null;
}

/**
 * 处理远程图片的derivative URL
 * 
 * @param string $url 原始URL
 * @param mixed $params derivative参数
 * @param SrcImage $src_image 源图片对象
 * @param string $rel_url 相对URL
 * @return string 处理后的URL
 */
function remote_images_get_derivative_url($url, $params, $src_image, $rel_url) {
    // 尝试获取远程URL
    $remote_url = remote_images_get_remote_url($src_image->id);
    
    if ($remote_url !== null) {
        // 对于远程图片，直接返回原始URL
        // 不应用任何尺寸调整，直接使用原始远程图片
        return $remote_url;
    }
    
    // 非远程图片，返回原始处理后的URL
    return $url;
}

/**
 * 处理远程图片的源URL
 * 
 * @param string $url 原始URL
 * @param SrcImage $src_image 源图片对象
 * @return string 处理后的URL
 */
function remote_images_get_src_image_url($url, $src_image) {
    // 尝试获取远程URL
    $remote_url = remote_images_get_remote_url($src_image->id);
    
    if ($remote_url !== null) {
        // 对于远程图片，直接返回原始URL
        return $remote_url;
    }
    
    // 非远程图片，返回原始处理后的URL
    return $url;
}

/**
 * 添加全局no-referrer策略
 */
function remote_images_add_no_referrer() {
    // 添加meta referrer标签
    echo '<meta name="referrer" content="no-referrer">'."\n";
    
    // 添加JavaScript为所有图片添加referrerpolicy属性
    echo '
<script type="text/javascript">
/* <![CDATA[ */
(function() {
    // 为所有图片添加referrerpolicy属性
    function addReferrerPolicy() {
        var images = document.querySelectorAll(\'img\');
        for (var i = 0; i < images.length; i++) {
            images[i].setAttribute(\'referrerpolicy\', \'no-referrer\');
        }
    }
    
    // 页面加载完成后执行
    if (document.readyState === \'loading\') {
        document.addEventListener(\'DOMContentLoaded\', addReferrerPolicy);
    } else {
        addReferrerPolicy();
    }
    
    // 监听动态添加的图片
    if (window.MutationObserver) {
        var observer = new MutationObserver(function(mutations) {
            mutations.forEach(function(mutation) {
                if (mutation.type === \'childList\') {
                    mutation.addedNodes.forEach(function(node) {
                        if (node.nodeType === 1) { // Element node
                            if (node.tagName === \'IMG\') {
                                node.setAttribute(\'referrerpolicy\', \'no-referrer\');
                            }
                            var imgs = node.querySelectorAll ? node.querySelectorAll(\'img\') : [];
                            for (var j = 0; j < imgs.length; j++) {
                                imgs[j].setAttribute(\'referrerpolicy\', \'no-referrer\');
                            }
                        }
                    });
                }
            });
        });
        
        if (document.body) {
            observer.observe(document.body, {
                childList: true,
                subtree: true
            });
        }
    }
})();
/* ]]> */
</script>';
}
?>