<div class="col-md-12">
  <div class="card card-primary card-outline mb-4">
    <div class="card-header">
      <div class="card-title">{$LANG.T0000001}</div>
    </div>
    <form action="/admin/homeworks/?a=save" method="post" enctype="multipart/form-data">
      <input type="hidden" name="id" value="{$smarty.post.id|default:''}" />
      <div class="card-body">
	  
		<div class="row mb-3">
		  <div class="col-6">
          <label class="form-label">{$LANG.T0000114}</label>
          <select class="form-select" name="status" required="required">
            <option value="on" {if $smarty.post.status|default:'' eq 'on'}selected="selected"{/if}>On</option>
            <option value="off" {if $smarty.post.status|default:'' eq 'off'}selected="selected"{/if}>Off</option>
          </select>
		 </div>
		 <div class="col-6">
          <label class="form-label">{$LANG.T0000107}</label>
          <select class="form-select" name="class" required="required">
          {foreach $smarty.post.classes as $k => $v}
            <option value="{$k}" {if $smarty.post.class|default:'' eq $k}selected="selected"{/if}>{$v}</option>
          {/foreach}
          </select>
        </div>
        </div>
		
        <div class="row mb-3">
		 <div class="col-6">
          <label class="form-label">{$LANG.T0000112}</label>
          <input type="text" name="title" class="form-control" value="{$smarty.post.title|default:''}"  required="required"/>
         </div>
		 <div class="col-6">
          <label class="form-label">{$LANG.T0000132}</label>
          <input type="date" name="deadline" class="form-control" value="{$smarty.post.deadline|default:''}" />
         </div>
        </div>
		
		<div class="mb-3">
          <label class="form-label">{$LANG.T0000131}</label>
          <textarea name="description" class="form-control" rows="4">{$smarty.post.description|default:''}</textarea>
        </div>
		<div class="mb-3">
          <label class="form-label">{$LANG.T0000133}</label>
          <input type="text" name="attachment" class="form-control" value="{$smarty.post.attachment|default:''}" />
        </div>
        
      </div>
      <div class="card-footer">
        <button type="submit" class="btn btn-success">{$LANG.T0000002}</button>
      </div>
    </form>
  </div>
</div>
