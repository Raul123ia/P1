#!/usr/bin/env python3
"""
Simple greeting module
"""

def greet(name="World"):
    """
    Returns a greeting message
    
    Args:
        name (str): The name to greet. Defaults to "World"
    
    Returns:
        str: A greeting message
    """
    return f"Ola, {name}!"


def main():
    """Main function to demonstrate the greeting"""
    print(greet())
    print(greet("Raul"))


if __name__ == "__main__":
    main()
