# Work Order Priority Feature

## Overview
Fitur priority pada Work Order memungkinkan user untuk mengatur tingkat urgensi dari permintaan barang. Priority ini akan mempengaruhi auto-selection category pada Order List dan priority pada Purchase Order.

## Database Changes

### Migration
- **File**: `database/migrations/2025_07_24_082503_add_priority_to_permohonan_barang_table.php`
- **Field**: `priority` (ENUM: 'low', 'normal', 'high', 'urgent')
- **Default**: 'normal'
- **Position**: After 'keperluan' field

### Model Updates
- **File**: `app/Models/PermohonanBarang.php`
- **Added to fillable**: `priority`
- **Constants**: `PRIORITY_LOW`, `PRIORITY_NORMAL`, `PRIORITY_HIGH`, `PRIORITY_URGENT`
- **Methods**: `getPriorityLabels()`, `getPriorityLabelAttribute()`, `getPriorityBadgeClassAttribute()`

## Priority Levels

### Priority Values
1. **Low** - Prioritas rendah
2. **Normal** - Prioritas standar (default)
3. **High** - Prioritas tinggi
4. **Urgent** - Prioritas mendesak

### Visual Indicators
- **Low**: Badge abu-abu (`bg-secondary`)
- **Normal**: Badge biru (`bg-info`)
- **High**: Badge kuning (`bg-warning`)
- **Urgent**: Badge merah (`bg-danger`)

## Form Updates

### Create Form
- **File**: `resources/views/work-order/create.blade.php`
- **Added**: Priority select field (required)
- **Added**: Keperluan textarea field
- **Position**: After unit selection, before items section

### Edit Form
- **File**: `resources/views/work-order/edit.blade.php`
- **Added**: Priority select field (required)
- **Added**: Keperluan textarea field
- **Pre-filled**: With existing data

## Controller Updates

### PermohonanBarangController
- **File**: `app/Http/Controllers/PermohonanBarangController.php`
- **Store method**: Added priority validation and handling
- **Update method**: Added priority validation and handling
- **Validation**: `'priority' => 'required|in:low,normal,high,urgent'`

### OrderListController
- **File**: `app/Http/Controllers/OrderListController.php`
- **getWorkOrdersByUnit method**: Added priority to select fields
- **Response**: Includes priority data for frontend

## Frontend Integration

### Order List Auto-Category
- **Logic**: WO dengan priority 'urgent' atau 'high' → OL category 'urgent'
- **File**: `resources/views/order-list/create.blade.php`
- **Function**: `autoSelectCategoryBasedOnWorkOrders()`

### Work Order Display
- **Priority Badge**: Dynamic color based on priority level
- **Filter**: Priority filter dropdown with all levels
- **Search**: Priority included in search functionality

## Workflow Chain

### Complete Priority Flow
1. **Work Order Creation**: User sets priority (low/normal/high/urgent)
2. **Order List Creation**: Auto-select category based on WO priority
   - WO priority 'urgent' atau 'high' → OL category 'urgent'
   - WO priority 'low' atau 'normal' → OL category 'normal'
3. **Purchase Order Creation**: Auto-select priority based on OL category
   - OL category 'urgent' → PO priority 'urgent'
   - OL category 'normal' → PO priority 'normal'

### Business Rules
- **High Priority**: Treated as urgent for auto-selection
- **Low Priority**: Treated as normal for auto-selection
- **User Override**: Users can manually change auto-selected values
- **Consistency**: Priority flows from WO → OL → PO

## API Endpoints

### Work Orders by Unit
- **Endpoint**: `GET /order-list/work-orders-by-unit`
- **Response**: Includes priority field
- **Usage**: Populates WO selection in OL form

### Work Order Items
- **Endpoint**: `GET /order-list/work-order-items`
- **Response**: Includes priority information
- **Usage**: Item loading with priority context

## Validation Rules

### Work Order Priority
- **Required**: Yes
- **Values**: low, normal, high, urgent
- **Default**: normal
- **Validation**: `required|in:low,normal,high,urgent`

### Keperluan Field
- **Required**: No
- **Type**: Text
- **Max Length**: 255 characters
- **Validation**: `nullable|string`

## User Experience

### Form Experience
1. **Priority Selection**: Dropdown with 4 options
2. **Visual Feedback**: Color-coded badges
3. **Default Value**: 'Normal' pre-selected
4. **Validation**: Required field with error messages

### Auto-Selection Experience
1. **WO Selection**: Priority visible in WO list
2. **OL Auto-Category**: Automatic based on WO priority
3. **PO Auto-Priority**: Automatic based on OL category
4. **Manual Override**: Users can change auto-selected values

## Benefits

### Operational Efficiency
- **Clear Priority Levels**: 4 distinct levels for better categorization
- **Automated Workflow**: Reduces manual selection errors
- **Consistent Priority Flow**: WO → OL → PO chain

### User Experience
- **Intuitive Interface**: Clear priority indicators
- **Flexible Override**: Manual changes when needed
- **Visual Feedback**: Color-coded priority badges

### Data Integrity
- **Validation**: Ensures valid priority values
- **Consistency**: Maintains priority throughout workflow
- **Audit Trail**: Priority changes tracked in activity log

## Future Enhancements

### Potential Improvements
1. **Priority-based Notifications**: Different notification levels
2. **Priority-based Approvals**: Different approval workflows
3. **Priority-based SLA**: Different service level agreements
4. **Priority Analytics**: Priority distribution reports

### Configuration Options
- **Custom Priority Levels**: Configurable priority values
- **Priority Rules**: Custom auto-selection rules
- **Priority Permissions**: Role-based priority access
- **Priority Templates**: Pre-defined priority settings

## Testing Scenarios

### Priority Creation
1. **Valid Priority**: All 4 priority levels
2. **Invalid Priority**: Non-existent values
3. **Default Priority**: Normal priority default
4. **Required Validation**: Empty priority field

### Auto-Selection Testing
1. **High Priority WO**: Should auto-select urgent OL category
2. **Urgent Priority WO**: Should auto-select urgent OL category
3. **Normal Priority WO**: Should auto-select normal OL category
4. **Low Priority WO**: Should auto-select normal OL category
5. **Mixed Priority WOs**: Should auto-select urgent if any high/urgent

### Workflow Testing
1. **WO Creation**: Priority saved correctly
2. **OL Creation**: Auto-category based on WO priority
3. **PO Creation**: Auto-priority based on OL category
4. **Manual Override**: User can change auto-selected values

## Migration Notes

### Database Migration
- **Safe Migration**: Adds nullable field with default
- **Existing Records**: Will have 'normal' priority
- **Rollback**: Can be safely rolled back

### Data Migration
- **Existing WOs**: Need priority assignment
- **Bulk Update**: Can be done via database query
- **Validation**: Ensure all records have valid priority

## Monitoring and Maintenance

### Performance Considerations
- **Index**: Consider adding index on priority field
- **Queries**: Priority-based filtering optimized
- **Caching**: Priority data cached where appropriate

### Maintenance Tasks
- **Priority Validation**: Regular checks for invalid values
- **Workflow Monitoring**: Track priority flow effectiveness
- **User Feedback**: Monitor user satisfaction with priority system 