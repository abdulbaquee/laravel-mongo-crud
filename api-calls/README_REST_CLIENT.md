# REST Client API Testing Files

This directory contains comprehensive REST client files for testing the User CRUD API endpoints. These files are designed to work with REST Client extensions in VS Code, IntelliJ IDEA, or any other REST client tool.

## Files Overview

### 1. `create_user.http`
- **Purpose**: Test user creation with various scenarios
- **Endpoints**: `POST /api/v1/users`
- **Scenarios**:
  - Basic user creation
  - Admin user creation
  - Manager user creation
  - Minimal data creation
  - Invalid data testing (password mismatch, invalid email)

### 2. `get_users.http`
- **Purpose**: Test user retrieval endpoints
- **Endpoints**: 
  - `GET /api/v1/users` (with various filters)
  - `GET /api/v1/users/active`
  - `GET /api/v1/users/role/{role}`
  - `GET /api/v1/users/{id}`
- **Features**:
  - Pagination testing
  - Search functionality
  - Status filtering
  - Role filtering
  - Sorting options
  - Multiple filter combinations

### 3. `update_user.http`
- **Purpose**: Test user update functionality
- **Endpoints**: `PUT /api/v1/users/{id}`
- **Scenarios**:
  - Basic info updates
  - Full profile updates
  - Password changes
  - Role changes
  - Status changes
  - Partial updates
  - Invalid data testing

### 4. `delete_user.http`
- **Purpose**: Test user deletion
- **Endpoints**: `DELETE /api/v1/users/{id}`
- **Scenarios**:
  - Valid user deletion
  - Non-existent user deletion
  - Invalid ID format testing

### 5. `user_status.http`
- **Purpose**: Test user status management
- **Endpoints**: `PATCH /api/v1/users/{id}/status`
- **Scenarios**:
  - Status changes (active, inactive, pending)
  - Invalid status testing
  - Missing status field testing

### 6. `test_api.http`
- **Purpose**: Test basic API functionality
- **Endpoints**: `GET /api/test`
- **Features**:
  - Health check testing
  - Different content type testing
  - Custom headers testing

### 7. `complete_user_workflow.http`
- **Purpose**: Complete end-to-end user workflow testing
- **Features**:
  - Step-by-step user lifecycle
  - Create → Read → Update → Delete workflow
  - Status and role management
  - Verification steps

## How to Use

### Prerequisites
1. Make sure your Laravel server is running:
   ```bash
   php artisan serve --host=0.0.0.0 --port=8000
   ```

2. Install a REST Client extension in your editor:
   - **VS Code**: Install "REST Client" extension
   - **IntelliJ IDEA**: Built-in HTTP Client
   - **Other editors**: Look for REST client extensions

### Testing Workflow

1. **Start with Basic Testing**:
   - Open `test_api.http` and run the health check
   - Verify the API is responding correctly

2. **Create Test Data**:
   - Open `create_user.http`
   - Run the "Create User - Basic" request
   - Copy the user ID from the response for use in other tests

3. **Test Retrieval**:
   - Open `get_users.http`
   - Replace `{id}` with the actual user ID from step 2
   - Test various retrieval scenarios

4. **Test Updates**:
   - Open `update_user.http`
   - Replace `{id}` with the actual user ID
   - Test different update scenarios

5. **Test Status Management**:
   - Open `user_status.http`
   - Replace `{id}` with the actual user ID
   - Test status changes

6. **Complete Workflow**:
   - Open `complete_user_workflow.http`
   - Follow the step-by-step workflow
   - Replace `{id}` placeholders with actual IDs as you go

### Environment Variables

The files use these environment variables:
- `@hostname`: API base URL (http://127.0.0.1:8000)
- `@version`: API version (v1)
- `@contentType`: Content type (application/json)

You can modify these in each file or create a shared environment file.

### Response Format

All API responses follow this consistent format:
```json
{
    "status": "success|error",
    "code": 200,
    "message": "Human readable message",
    "data": {...},
    "errors": {...} // Only for validation errors
}
```

### Common HTTP Status Codes

- `200 OK`: Successful operation
- `201 Created`: Resource created successfully
- `400 Bad Request`: Invalid request data
- `404 Not Found`: Resource not found
- `422 Unprocessable Entity`: Validation errors
- `500 Internal Server Error`: Server error

### Testing Tips

1. **Replace IDs**: Always replace `{id}` placeholders with actual user IDs from previous responses
2. **Check Responses**: Verify response status codes and data structure
3. **Test Error Cases**: Don't skip the invalid data tests
4. **Use Workflow**: Follow the complete workflow for comprehensive testing
5. **Clean Up**: Use the delete endpoints to clean up test data

### Troubleshooting

1. **Connection Issues**:
   - Verify the server is running on the correct port
   - Check if the hostname is correct for your setup

2. **404 Errors**:
   - Ensure you're using the correct user ID
   - Check if the user was deleted in previous tests

3. **Validation Errors**:
   - Review the request payload
   - Check required fields and data formats

4. **Server Errors**:
   - Check Laravel logs: `tail -f storage/logs/laravel.log`
   - Verify MongoDB connection

## Next Steps

Once you're comfortable with the User CRUD testing, you can:
1. Create similar files for Project CRUD testing
2. Add authentication testing
3. Create performance testing scenarios
4. Add automated testing scripts

These REST client files provide comprehensive coverage of all User CRUD operations and can serve as documentation for your API endpoints. 