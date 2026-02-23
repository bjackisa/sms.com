<div class="col-md-12">
  <div class="card card-primary card-outline mb-4">
    <div class="card-header">
      <div class="card-title">{$LANG.T0000001}</div>
    </div>
    <form action="/user/notices/?a=save" method="post">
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
          <label class="form-label">{$LANG.T0000113}</label>
          <select class="form-select" name="type" required="required">
            <option value="public" {if $smarty.post.type|default:'' eq 'public'}selected="selected"{/if}>Public</option>
            <option value="private" {if $smarty.post.type|default:'' eq 'private'}selected="selected"{/if}>Private</option>
          </select>
         </div>
        </div>		
		<div class="row mb-3">
		 <div class="col-6">
          <label class="form-label">{$LANG.T0000136}</label>
          <input type="date" name="start" class="form-control" value="{$smarty.post.start|default:''}"  required="required"/>
         </div>
		 <div class="col-6">
          <label class="form-label">{$LANG.T0000137}</label>
          <input type="date" name="end" class="form-control" value="{$smarty.post.end|default:''}"  required="required"/>
         </div>
        </div>       
        <div class="mb-3">
          <label class="form-label">{$LANG.T0000112}</label>
          <input type="text" name="title" class="form-control" value="{$smarty.post.title|default:''}"  required="required"/>
        </div>
        <div class="mb-3">
          <label class="form-label">{$LANG.T0000107}</label>
          <select class="form-select" name="class" required="required">
          {foreach $smarty.post.classes as $k => $v}
           <option value="{$k}" {if $smarty.post.class|default:'' eq $k}selected="selected"{/if}>{$v}</option>
          {/foreach}
          </select>
        </div>
		<div class="mb-3">
          <label class="form-label">{$LANG.T0000131}</label>
          <textarea name="description" class="form-control" rows="4">{$smarty.post.description|default:''}</textarea>
        </div>
      </div>
      <div class="card-footer">
        <button type="submit" class="btn btn-success">{$LANG.T0000002}</button>
      </div>
    </form>
  </div>
</div>
