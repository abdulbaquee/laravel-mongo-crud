# API Calls - REST Client Files

This folder contains all the REST client files for testing the User CRUD API endpoints. These files are designed to work with REST Client extensions in VS Code, IntelliJ IDEA, or any other REST client tool.

## 📁 Files Overview

| File | Purpose | Endpoints |
|------|---------|-----------|
| `create_user.http` | Test user creation with various scenarios | `POST /api/v1/users` |
| `get_users.http` | Test user retrieval endpoints | `GET /api/v1/users` (with filters) |
| `update_user.http` | Test user update functionality | `PUT /api/v1/users/{id}` |
| `delete_user.http` | Test user deletion | `DELETE /api/v1/users/{id}` |
| `user_status.http` | Test user status management | `PATCH /api/v1/users/{id}/status` |
| `test_api.http` | Test basic API functionality | `GET /api/test` |
| `complete_user_workflow.http` | Complete end-to-end workflow testing | All CRUD operations |

## 🚀 Quick Start

1. **Start your Laravel server**:
   ```bash
   php artisan serve --host=0.0.0.0 --port=8000
   ```

2. **Install REST Client extension** in your editor

3. **Open any `.http` file** and click "Send Request" above each request

4. **Follow the testing workflow**:
   - Start with `test_api.http` to verify API is working
   - Use `create_user.http` to create test data
   - Copy user IDs from responses and replace `{id}` placeholders
   - Test all other endpoints systematically

## 📋 Testing Workflow

1. **Basic Testing**: `test_api.http`
2. **Create Data**: `create_user.http`
3. **Retrieve Data**: `get_users.http`
4. **Update Data**: `update_user.http`
5. **Status Management**: `user_status.http`
6. **Delete Data**: `delete_user.http`
7. **Complete Workflow**: `complete_user_workflow.http`

## 🔧 Environment Variables

All files use these environment variables:
- `@hostname`: API base URL (http://127.0.0.1:8000)
- `@version`: API version (v1)
- `@contentType`: Content type (application/json)

## 📖 Detailed Documentation

For comprehensive usage instructions, troubleshooting tips, and advanced testing scenarios, see:
- [README_REST_CLIENT.md](README_REST_CLIENT.md) - Complete documentation

## 🎯 API Endpoints Covered

### Core CRUD Operations
- `GET /api/v1/users` - List users with pagination and filters
- `POST /api/v1/users` - Create new user
- `GET /api/v1/users/{id}` - Get specific user
- `PUT /api/v1/users/{id}` - Update user
- `DELETE /api/v1/users/{id}` - Delete user

### Additional Operations
- `GET /api/v1/users/active` - Get active users only
- `GET /api/v1/users/role/{role}` - Get users by role
- `PATCH /api/v1/users/{id}/status` - Change user status

## ✅ Response Format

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

## 🔍 Common HTTP Status Codes

- `200 OK`: Successful operation
- `201 Created`: Resource created successfully
- `400 Bad Request`: Invalid request data
- `404 Not Found`: Resource not found
- `422 Unprocessable Entity`: Validation errors
- `500 Internal Server Error`: Server error

## 💡 Tips

1. **Replace IDs**: Always replace `{id}` placeholders with actual user IDs from previous responses
2. **Check Responses**: Verify response status codes and data structure
3. **Test Error Cases**: Don't skip the invalid data tests
4. **Use Workflow**: Follow the complete workflow for comprehensive testing
5. **Clean Up**: Use the delete endpoints to clean up test data

## 🛠️ Troubleshooting

1. **Connection Issues**: Verify server is running on correct port
2. **404 Errors**: Ensure you're using correct user ID
3. **Validation Errors**: Review request payload and required fields
4. **Server Errors**: Check Laravel logs and MongoDB connection

---

**Note**: These files provide comprehensive coverage of all User CRUD operations and can serve as both testing tools and API documentation. 