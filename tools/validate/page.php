<?php
/**
 * Prints an HTML page that loads WordPress's own block parser and checks every pattern,
 * template and demo page. Run: tools/bin/wp eval-file tools/validate/page.php > file.html,
 * open in headless Chrome and read the result from the DOM.
 */
$theme = get_stylesheet_directory();
$items = array();
foreach ( array_merge( glob( "$theme/patterns/*.php" ), glob( "$theme/plugin-patterns/*.php" ) ) as $f ) {
	ob_start(); include $f; $items[ 'pattern:' . basename( dirname( $f ) ) . '/' . basename( $f ) ] = ob_get_clean();
}
foreach ( array_merge( glob( "$theme/templates/*.html" ), glob( "$theme/parts/*.html" ) ) as $f ) {
	$items[ 'template:' . basename( $f ) ] = file_get_contents( $f );
}
foreach ( get_posts( array( 'post_type' => array( 'page', 'post' ), 'numberposts' => -1 ) ) as $p ) {
	$items[ 'post:' . get_page_uri( $p ) ] = $p->post_content;
}
wp_enqueue_script( 'wp-block-library' );
wp_enqueue_script( 'wp-format-library' );
echo "<!doctype html><html><head><meta charset='utf-8'>";
wp_scripts()->do_items( array( 'wp-block-library', 'wp-format-library' ) );
echo '</head><body><pre id="out">running</pre><script>';
echo 'const ITEMS=' . wp_json_encode( $items ) . ';';
?>
(function(){
  const out=[]; wp.blockLibrary.registerCoreBlocks();
  ['swim-club/x'].length;
  const walk=(blocks,name)=>blocks.forEach(b=>{
    if(b.isValid===false) out.push(name+' :: '+b.name+' :: '+(b.validationIssues||[]).map(i=>i.args&&i.args.slice(0,1).join(' ')).join(' | ').slice(0,300));
    if(b.name==='core/missing') out.push(name+' :: missing '+(b.attributes&&b.attributes.originalName));
    walk(b.innerBlocks||[],name);
  });
  let n=0;
  for(const [k,v] of Object.entries(ITEMS)){ n++; try{ walk(wp.blocks.parse(v),k);}catch(e){out.push(k+' :: error '+e.message);} }
  document.getElementById('out').textContent='CHECKED '+n+'\n'+(out.length?out.join('\n'):'ALL VALID');
})();
</script></body></html>
