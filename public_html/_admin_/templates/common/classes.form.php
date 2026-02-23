<div class="col-md-12">
  <div class="card card-primary card-outline mb-4">
    <div class="card-header">
      <div class="card-title">{$LANG.T0000001}</div>
    </div>
    <form action="/admin/classes/?a=save" method="post">
      <input type="hidden" name="id" value="{$smarty.post.id|default:''}" />
      <div class="card-body">
	    <div class="mb-3">
          <label class="form-label">{$LANG.T0000114}</label>
          <select class="form-select" name="status" required="required">
            <option value="on" {if $smarty.post.status|default:'' eq 'on'}selected="selected"{/if}>On</option>
            <option value="off" {if $smarty.post.status|default:'' eq 'off'}selected="selected"{/if}>Off</option>
          </select>
        </div>
		
        <div class="mb-3">
          <label class="form-label">{$LANG.T0000102}</label>
          <input type="text" name="name" class="form-control" value="{$smarty.post.name|default:''}"  required="required"/>
        </div>
		
        <div class="mb-3">
          <label class="form-label">{$LANG.T0000103}</label>
          <select class="form-select" name="section" required="required">
            <option {if $smarty.post.section|default:'' eq 'A'}selected="selected"{/if}>A</option>
            <option {if $smarty.post.section|default:'' eq 'B'}selected="selected"{/if}>B</option>
            <option {if $smarty.post.section|default:'' eq 'C'}selected="selected"{/if}>C</option>
            <option {if $smarty.post.section|default:'' eq 'D'}selected="selected"{/if}>D</option>
          </select>
        </div>
      </div>
      <div class="card-footer">
        <button type="submit" class="btn btn-success">{$LANG.T0000002}</button>
      </div>
    </form>
  </div>
</div>
